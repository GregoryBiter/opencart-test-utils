<?php

namespace Gbitstudio\OpenCartTestUtils;

/**
 * Класс для компиляции модификаций OCMOD
 */
class OcmodCompiler
{
    private $modifications = [];

    /**
     * Добавляет OCMOD XML для обработки
     */
    public function addModification(string $xml)
    {
        $dom = new \DOMDocument('1.0', 'UTF-8');
        $dom->loadXML($xml);

        $files = $dom->getElementsByTagName('file');

        foreach ($files as $file) {
            $path = $file->getAttribute('path');
            $operations = $file->getElementsByTagName('operation');

            foreach ($operations as $operation) {
                $search = $operation->getElementsByTagName('search')->item(0);
                $add = $operation->getElementsByTagName('add')->item(0);

                if ($search && $add) {
                    $this->modifications[$path][] = [
                        'search' => $search->nodeValue,
                        'trim'   => $search->getAttribute('trim') !== 'false',
                        'index'  => $search->getAttribute('index'),
                        'add'    => $add->nodeValue,
                        'position' => $add->getAttribute('position'),
                        'offset' => (int)$add->getAttribute('offset'),
                    ];
                }
            }
        }
    }

    /**
     * Применяет модификации к содержимому файла
     */
    public function apply(string $path, string $content): string
    {
        // Находим подходящие модификации (поддержка glob-подобных путей в OCMOD)
        $applicableModifications = [];
        foreach ($this->modifications as $modPath => $ops) {
            if ($this->matchPath($modPath, $path)) {
                $applicableModifications = array_merge($applicableModifications, $ops);
            }
        }

        if (!$applicableModifications) {
            return $content;
        }

        $lines = explode("\n", str_replace(["\r\n", "\r"], "\n", $content));

        foreach ($applicableModifications as $mod) {
            $search = $mod['trim'] ? trim($mod['search']) : $mod['search'];
            $indexes = $mod['index'] !== '' ? explode(',', $mod['index']) : [];
            
            $found_count = 0;
            $new_lines = [];
            
            for ($i = 0; $i < count($lines); $i++) {
                $line = $lines[$i];
                $match = false;
                
                if ($mod['trim']) {
                    if (trim($line) == $search) {
                        $match = true;
                    }
                } else {
                    if (strpos($line, $search) !== false) {
                        $match = true;
                    }
                }

                if ($match) {
                    $found_count++;
                    
                    if (!$indexes || in_array($found_count - 1, $indexes)) {
                        $add = $mod['add'];
                        $position = $mod['position'];
                        $offset = $mod['offset'];

                        switch ($position) {
                            case 'replace':
                                $new_lines[] = $add;
                                break;
                            case 'before':
                                $new_lines[] = $add;
                                $new_lines[] = $line;
                                break;
                            case 'after':
                                $new_lines[] = $line;
                                $new_lines[] = $add;
                                break;
                            default:
                                $new_lines[] = $line;
                                break;
                        }
                        continue;
                    }
                }
                
                $new_lines[] = $line;
            }
            
            $lines = $new_lines;
        }

        return implode("\n", $lines);
    }

    /**
     * Проверяет соответствие пути OCMOD реальному пути
     */
    private function matchPath(string $modPath, string $filePath): bool
    {
        // Упрощенная проверка: OCMOD пути часто начинаются с catalog/ или admin/
        // и могут содержать *, например catalog/view/theme/*/template/product/product.twig
        $pattern = str_replace(['/', '*'], ['\/', '.*'], $modPath);
        return (bool)preg_match('/' . $pattern . '/', $filePath);
    }
}
