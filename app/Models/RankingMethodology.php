<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RankingMethodology extends Model
{
    use HasFactory;

    protected $fillable = [
        'provider_code',
        'provider_name',
        'version',
        'methodology_data',
        'meta',
        'is_active',
        'verified_at',
    ];

    protected $casts = [
        'methodology_data' => 'array',
        'meta' => 'array',
        'is_active' => 'boolean',
        'verified_at' => 'datetime',
    ];

    /**
     * Get the active methodology for a provider
     */
    public static function getActive(string $providerCode): ?self
    {
        return static::where('provider_code', $providerCode)
            ->where('is_active', true)
            ->latest('version')
            ->first();
    }

    /**
     * Get a specific section from the methodology data
     */
    public function getSection(string $path): mixed
    {
        $data = $this->methodology_data;
        $keys = explode('.', $path);
        
        foreach ($keys as $key) {
            if (!isset($data[$key])) {
                return null;
            }
            $data = $data[$key];
        }
        
        return $data;
    }

    /**
     * Get all indicators with their weights
     */
    public function getIndicators(): array
    {
        return $this->getSection('indicators') ?? [];
    }

    /**
     * Get survey rules for a specific survey type
     */
    public function getSurveyRules(string $surveyType): array
    {
        return $this->getSection("surveys.{$surveyType}") ?? [];
    }

    /**
     * Export methodology as structured text for AI consumption
     */
    public function toAIReadableFormat(): string
    {
        $output = [];
        $output[] = "# {$this->provider_name} Methodology";
        $output[] = "Version: {$this->version}";
        $output[] = "Last Verified: " . ($this->verified_at?->format('Y-m-d') ?? 'Not verified');
        $output[] = "";
        
        $this->formatSectionForAI($this->methodology_data, $output, 0);
        
        return implode("\n", $output);
    }

    /**
     * Recursively format sections for AI readability
     */
    protected function formatSectionForAI(array $data, array &$output, int $depth): void
    {
        $indent = str_repeat("  ", $depth);
        
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                if (isset($value['_title'])) {
                    $output[] = "";
                    $output[] = "{$indent}## " . $value['_title'];
                    if (isset($value['_description'])) {
                        $output[] = "{$indent}{$value['_description']}";
                    }
                    unset($value['_title'], $value['_description']);
                    $this->formatSectionForAI($value, $output, $depth + 1);
                } elseif ($this->isAssociativeArray($value)) {
                    $output[] = "{$indent}### {$key}:";
                    $this->formatSectionForAI($value, $output, $depth + 1);
                } else {
                    $output[] = "{$indent}- {$key}:";
                    foreach ($value as $item) {
                        if (is_array($item)) {
                            $output[] = "{$indent}  - " . json_encode($item);
                        } else {
                            $output[] = "{$indent}  - {$item}";
                        }
                    }
                }
            } else {
                $output[] = "{$indent}- {$key}: {$value}";
            }
        }
    }

    protected function isAssociativeArray(array $arr): bool
    {
        if (empty($arr)) return false;
        return array_keys($arr) !== range(0, count($arr) - 1);
    }
}

