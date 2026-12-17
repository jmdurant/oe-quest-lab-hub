<?php
declare(strict_types=1);

// No OpenEMR, database, patient record or Quest connection.
namespace OpenEMR\Common\Logging {
    final class SystemLogger { public function info(...$args): void {} }
}

namespace {
    use Juggernaut\Quest\Module\Services\QuestDocumentService;
    use Juggernaut\Quest\Module\SimClinicNow;

    final class Document {
        private string $date;
        private string $docdate;
        public function set_date(string $date): void { $this->date = $date; }
        public function set_docdate(string $date): void { $this->docdate = $date; }
        public function get_id(): int { return 41; }
        public function createDocument($pid, $category, $name, $mime, &$bytes): string {
            if ($this->date !== '2030-07-09 23:23:45' || $this->docdate !== '2030-07-09'
                || $name !== 'quest_REQ_2030-07-09-232345_order_21.pdf') {
                throw new RuntimeException('Requisition file and clinical entry must share the clinic date');
            }
            return '';
        }
    }
    function sqlQuery($query, $params): array { return ['id' => 7]; }
    function sqlStatement($query, $params): void {
        if ($params !== ['2030-07-09-232345', 21, 41]) throw new RuntimeException('Wrong document link');
    }
    require __DIR__ . '/../src/SimClinicNow.php';
    require __DIR__ . '/../src/Services/QuestDocumentService.php';
    putenv('OPENEMR_SIMCLINIC_MODE=true');
    $GLOBALS['gbl_time_zone'] = 'America/New_York';
    $_SERVER['HTTP_X_SIMCLINIC_AS_OF'] = '2030-07-10T03:23:45Z';
    SimClinicNow::pinReal(new DateTimeImmutable('2026-12-01T12:00:00Z'));
    if ((new QuestDocumentService())->storeRequisitionPdf(11, 21, 'synthetic') !== 41) {
        throw new RuntimeException('Missing document receipt');
    }
    echo "PASS Quest requisition document clock\n";
}
