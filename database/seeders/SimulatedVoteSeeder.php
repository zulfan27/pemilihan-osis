<?php

namespace Database\Seeders;

use App\Models\Candidate;
use App\Models\Vote;
use App\Models\Voter;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SimulatedVoteSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new RuntimeException('Simulated votes can only be seeded in local or testing environments.');
        }

        $candidateIds = Candidate::query()
            ->orderBy('nomor_urut')
            ->pluck('id')
            ->map(fn ($id): int => (int) $id)
            ->all();

        if ($candidateIds === []) {
            throw new RuntimeException('Add at least one candidate before seeding simulated votes.');
        }

        $summary = DB::transaction(function () use ($candidateIds): array {
            $voters = collect();

            for ($number = 1; $number <= 8; $number++) {
                $token = sprintf('DEMO26%02d', $number);
                $name = sprintf('SIMULASI Pemilih %02d', $number);

                $voter = Voter::query()->firstOrCreate(
                    ['token' => $token],
                    [
                        'nama' => $name,
                        'kelas' => 'SIMULASI',
                        'rfid_uid' => null,
                        'status_memilih' => false,
                    ]
                );

                if ($voter->nama !== $name || $voter->kelas !== 'SIMULASI') {
                    throw new RuntimeException("Token {$token} belongs to a non-simulation voter.");
                }

                $voters->push($voter);
            }

            $voterIds = $voters->pluck('id')->all();
            $alreadyVotedIds = Vote::query()
                ->whereIn('voter_id', $voterIds)
                ->pluck('voter_id')
                ->all();
            $alreadyVotedLookup = array_fill_keys($alreadyVotedIds, true);
            $pendingVoters = $voters->filter(function (Voter $voter) use ($alreadyVotedLookup): bool {
                if (isset($alreadyVotedLookup[$voter->id])) {
                    if (! $voter->status_memilih) {
                        $voter->update(['status_memilih' => true]);
                    }

                    return false;
                }

                if ($voter->status_memilih) {
                    throw new RuntimeException("Simulation voter {$voter->token} is marked as voted without a vote record.");
                }

                return true;
            });

            $candidateVoteCounts = Vote::query()
                ->whereIn('voter_id', $voterIds)
                ->selectRaw('candidate_id, COUNT(*) as vote_count')
                ->groupBy('candidate_id')
                ->pluck('vote_count', 'candidate_id')
                ->map(fn ($count): int => (int) $count)
                ->all();

            foreach ($pendingVoters as $voter) {
                $minimumVotes = min(array_map(
                    fn (int $candidateId): int => $candidateVoteCounts[$candidateId] ?? 0,
                    $candidateIds
                ));
                $leastVotedCandidates = array_values(array_filter(
                    $candidateIds,
                    fn (int $candidateId): bool => ($candidateVoteCounts[$candidateId] ?? 0) === $minimumVotes
                ));
                $candidateId = $leastVotedCandidates[random_int(0, count($leastVotedCandidates) - 1)];

                Vote::query()->create([
                    'voter_id' => $voter->id,
                    'candidate_id' => $candidateId,
                    'created_at' => now(),
                ]);
                $voter->update(['status_memilih' => true]);
                $candidateVoteCounts[$candidateId] = ($candidateVoteCounts[$candidateId] ?? 0) + 1;
            }

            return [
                'voters' => $voters->count(),
                'votes' => Vote::query()->whereIn('voter_id', $voterIds)->count(),
                'candidate_vote_counts' => $candidateVoteCounts,
            ];
        });

        $this->command->info("Simulation voters: {$summary['voters']}");
        $this->command->info("Simulation votes recorded: {$summary['votes']}");
        $this->command->info('Each vote is assigned randomly while keeping candidate totals balanced.');
    }
}
