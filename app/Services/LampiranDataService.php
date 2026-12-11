<?php

namespace App\Services;

class LampiranDataService
{
    private const SESSION_KEY = 'lampiran_xi_entries';

    /**
     * @return array<string, array>
     */
    public function getEntries(): array
    {
        return session(self::SESSION_KEY, []);
    }

    public function upsertEntry(array $parsed): void
    {
        $entries = $this->getEntries();
        $key = $this->makeKey($parsed['opd'], $parsed['sub_kegiatan_kode'], $parsed['sub_kegiatan_nama']);
        $entries[$key] = $parsed;
        session([self::SESSION_KEY => $entries]);
    }

    public function removeEntry(string $key): void
    {
        $entries = $this->getEntries();
        unset($entries[$key]);
        session([self::SESSION_KEY => $entries]);
    }

    public function clearAll(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    public function getGroupedData(): array
    {
        $entries = $this->getEntries();
        $opdMap = [];
        $tahun = '2027';

        foreach ($entries as $key => $entry) {
            if (!empty($entry['tahun'])) {
                $tahun = $entry['tahun'];
            }

            $opdKey = mb_strtolower(trim($entry['opd']));
            if (!isset($opdMap[$opdKey])) {
                $opdMap[$opdKey] = [
                    'opd' => $entry['opd'],
                    'sub_kegiatans' => [],
                    'opd_total' => 0.0,
                ];
            }

            $entry['entry_key'] = $key;
            $opdMap[$opdKey]['sub_kegiatans'][] = $entry;
            $opdMap[$opdKey]['opd_total'] += (float) $entry['total'];
        }

        // Sort OPDs alphabetically (case-insensitive)
        uasort($opdMap, fn (array $a, array $b) => strnatcasecmp($a['opd'], $b['opd']));

        $grandTotal = 0.0;
        $totalItems = 0;
        $totalSubKegiatan = 0;

        foreach ($opdMap as &$opdGroup) {
            usort($opdGroup['sub_kegiatans'], function (array $a, array $b) {
                $cmp = strnatcasecmp($a['sub_kegiatan_kode'], $b['sub_kegiatan_kode']);
                return $cmp !== 0 ? $cmp : strnatcasecmp($a['sub_kegiatan_nama'], $b['sub_kegiatan_nama']);
            });
            $grandTotal += $opdGroup['opd_total'];
            $totalSubKegiatan += count($opdGroup['sub_kegiatans']);
            foreach ($opdGroup['sub_kegiatans'] as $sub) {
                $totalItems += count($sub['items']);
            }
        }
        unset($opdGroup);

        return [
            'tahun' => $tahun,
            'opds' => array_values($opdMap),
            'grand_total' => $grandTotal,
            'total_opd' => count($opdMap),
            'total_sub_kegiatan' => $totalSubKegiatan,
            'total_items' => $totalItems,
        ];
    }

    private function makeKey(string $opd, string $kode, string $nama): string
    {
        $normOpd = mb_strtolower(trim($opd));
        $normSub = $kode !== '' ? mb_strtolower(trim($kode)) : mb_strtolower(trim($nama));
        return md5($normOpd . '|' . $normSub);
    }
}
