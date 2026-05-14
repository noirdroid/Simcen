<?php
declare(strict_types=1);

$ascii = static function (string $text): string {
    $normalized = preg_replace('/\s+/', ' ', trim($text));
    $converted = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $normalized ?: '');

    return $converted !== false ? $converted : ($normalized ?: '');
};

$pad = static function (string $text, int $width) use ($ascii): string {
    $plain = $ascii($text);
    if (strlen($plain) > $width) {
        $plain = substr($plain, 0, $width - 1) . '.';
    }

    return str_pad($plain, $width);
};

$wrap = static function (string $text, int $width) use ($ascii): array {
    $plain = $ascii($text);
    if ($plain === '') {
        return [''];
    }

    $chunks = [];
    while (strlen($plain) > $width) {
        $slice = substr($plain, 0, $width);
        $breakPos = strrpos($slice, ' ');
        if ($breakPos === false || $breakPos < (int)($width * 0.4)) {
            $breakPos = $width;
        }
        $chunks[] = rtrim(substr($plain, 0, $breakPos));
        $plain = ltrim(substr($plain, $breakPos));
    }
    $chunks[] = $plain;

    return $chunks;
};

$buildPdf = static function (array $pages): string {
    $objects = [];
    $objects[1] = '1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj';
    $objects[3] = '3 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Courier >> endobj';

    $next = 4;
    $pageRefs = [];
    foreach ($pages as $lines) {
        $pageObj = $next++;
        $contentObj = $next++;
        $pageRefs[] = $pageObj . ' 0 R';

        $stream = "BT\n/F1 9 Tf\n36 560 Td\n";
        foreach ($lines as $line) {
            $stream .= '(' . str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $line) . ") Tj\n0 -13 Td\n";
        }
        $stream .= "ET\n";

        $objects[$pageObj] = $pageObj . ' 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 842 595] /Resources << /Font << /F1 3 0 R >> >> /Contents ' . $contentObj . " 0 R >> endobj";
        $objects[$contentObj] = $contentObj . ' 0 obj << /Length ' . strlen($stream) . " >> stream\n" . $stream . "endstream endobj";
    }

    $objects[2] = '2 0 obj << /Type /Pages /Kids [' . implode(' ', $pageRefs) . '] /Count ' . count($pageRefs) . ' >> endobj';
    ksort($objects);

    $pdf = "%PDF-1.4\n";
    $offsets = [0 => 0];
    foreach ($objects as $num => $object) {
        $offsets[$num] = strlen($pdf);
        $pdf .= $object . "\n";
    }

    $maxObj = max(array_keys($objects));
    $xrefOffset = strlen($pdf);
    $pdf .= "xref\n0 " . ($maxObj + 1) . "\n";
    $pdf .= "0000000000 65535 f \n";
    for ($i = 1; $i <= $maxObj; $i++) {
        $offset = $offsets[$i] ?? 0;
        $pdf .= sprintf('%010d 00000 n ', $offset) . "\n";
    }
    $pdf .= "trailer << /Size " . ($maxObj + 1) . " /Root 1 0 R >>\n";
    $pdf .= "startxref\n" . $xrefOffset . "\n%%EOF";

    return $pdf;
};

$rows = [];
$rows[] = 'REPORTE DE SOLICITUDES RECHAZADAS';
$rows[] = str_repeat('-', 130);
$rows[] = $pad('USUARIO', 16) . ' ' . $pad('FECHA', 10) . ' ' . $pad('FICHERO', 40) . ' ' . $pad('COPIAS', 6) . ' ' . $pad('ESPECIALIDAD', 18) . ' ' . $pad('MOTIVOS RECHAZO', 34);
$rows[] = str_repeat('-', 130);

foreach ($contenido as $row) {
    $usuario = is_array($row) ? (string)($row['usuario'] ?? '') : (string)($row->usuario ?? '');
    $fecha = is_array($row) ? (string)($row['fecha_envio'] ?? '') : (string)($row->fecha_envio ?? '');
    $fichero = is_array($row) ? (string)($row['nombre_fichero'] ?? '') : (string)($row->nombre_fichero ?? '');
    $copias = is_array($row) ? (string)($row['cantidad_copias'] ?? '') : (string)($row->cantidad_copias ?? '');
    $especialidad = is_array($row) ? (string)($row['especialidad'] ?? '') : (string)($row->especialidad ?? '');
    $motivo = is_array($row)
        ? (string)($row['motivos_rechazo'] ?? $row['motivo_rechazo'] ?? $row['motivo'] ?? $row['motivosrechazo'] ?? '')
        : (string)($row->motivos_rechazo ?? $row->motivo_rechazo ?? $row->motivo ?? $row->motivosrechazo ?? '');

    $fileParts = $wrap($fichero, 40);
    $motivoParts = $wrap($motivo, 34);
    $lineCount = max(1, count($fileParts), count($motivoParts));
    for ($i = 0; $i < $lineCount; $i++) {
        $rows[] =
            $pad($i === 0 ? $usuario : '', 16) . ' ' .
            $pad($i === 0 ? $fecha : '', 10) . ' ' .
            $pad($fileParts[$i] ?? '', 40) . ' ' .
            $pad($i === 0 ? $copias : '', 6) . ' ' .
            $pad($i === 0 ? $especialidad : '', 18) . ' ' .
            $pad($motivoParts[$i] ?? '', 34);
    }
    $rows[] = str_repeat('-', 130);
}

$linesPerPage = 40;
$pages = array_chunk($rows, $linesPerPage);
$pdfBinary = $buildPdf($pages);

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="solicitudes_rechazadas.pdf"');
header('Content-Length: ' . strlen($pdfBinary));
echo $pdfBinary;
exit;
