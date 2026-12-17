<?php
declare(strict_types=1);
namespace Juggernaut\Quest\Module;

require_once __DIR__ . '/SimClinicNow.php';

/** OpenEMR's Document constructor reads the PHP wall clock, even in a simulated request.
 * Use only before createDocument. A caller can still file a different original document
 * day. Never stamp a retrieved document, its revision or its expiration.
 */
final class DocumentClock
{
    public static function stampNew(object $document): object
    {
        $received = SimClinicNow::clinicSql();
        $document->set_date($received);
        $document->set_docdate(substr($received, 0, 10));
        return $document;
    }
}
