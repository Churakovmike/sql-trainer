<?php

namespace App\Repositories;

class SamplesRepository
{
    public function get(string $schemaName, string $statement): array
    {
        $result = $this->db($schemaName)->prepare($statement)->execute();

        return $this->prepareResult($result);
    }

    private function db(string $schemaName): \SQLite3
    {
        $db = new \SQLite3(storage_path("databaseSamples/{$schemaName}.sqlite"), SQLITE3_OPEN_READONLY);
        $db->enableExceptions(true);
        $db->enableExtendedResultCodes(true);

        return $db;
    }

    private function prepareResult(\SQLite3Result $result): array
    {
        $data = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $data[] = $row;
        }

        $result->finalize();

        return $data;
    }
}
