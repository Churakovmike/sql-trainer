<?php

namespace App\Shared\Samples;

enum SampleSchemas: string
{
    case TEST_SCHEMA = 'testsamples';
    case HOSPITAL_SCHEMA = 'hospital';

    public static function presentForSelect(): array
    {
        return array_map(fn(SampleSchemas $sampleSchema) => ['value' => $sampleSchema->value, 'name' => $sampleSchema->value], self::cases());
    }
}
