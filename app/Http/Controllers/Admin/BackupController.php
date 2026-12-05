<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

// Controller backup database khusus Admin untuk melihat info tabel dan mengunduh dump .sql
class BackupController extends Controller
{
    // Tampilkan nama database aktif dan jumlah tabel yang akan dibackup
    public function index(): View
    {
        $driver = DB::getDriverName();
        if ($driver === 'sqlite') {
            $tables = DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");
        } else {
            $tables = DB::select('SHOW TABLES');
        }

        $dbName = config('database.connections.' . config('database.default') . '.database');
        $tableCount = count($tables);

        return view('admin.backup.index', [
            'dbName'     => $dbName,
            'tableCount' => $tableCount,
        ]);
    }

    // Generate file .sql secara streaming (struktur CREATE TABLE + INSERT data per 100 baris) lalu unduh ke browser
    public function download(): StreamedResponse
    {
        $fileName = 'backup-sukasari1-' . date('Y-m-d-His') . '.sql';

        ActivityLog::record('backup_database', null, ['filename' => $fileName]);

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');

            fwrite($handle, "-- Backup Database Rayon Sukasari 1 SMK Wikrama Bogor\n");
            fwrite($handle, "-- Tanggal: " . date('Y-m-d H:i:s') . "\n\n");
            fwrite($handle, "SET FOREIGN_KEY_CHECKS=0;\n\n");

            $driver = DB::getDriverName();
            if ($driver === 'sqlite') {
                $tables = DB::select("SELECT name as tbl FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");
                foreach ($tables as $t) {
                    $tableName = $t->tbl;
                    fwrite($handle, "-- Table: {$tableName}\n");
                }
            } else {
                $tables = DB::select('SHOW TABLES');
                $prop = 'Tables_in_' . config('database.connections.mysql.database');

                foreach ($tables as $t) {
                    $tableName = $t->$prop ?? array_values((array) $t)[0];

                    // Create table SQL
                    $create = DB::select("SHOW CREATE TABLE `{$tableName}`");
                    $createTableSql = $create[0]->{'Create Table'} ?? '';

                    fwrite($handle, "-- Table structure for {$tableName}\n");
                    fwrite($handle, "DROP TABLE IF EXISTS `{$tableName}`;\n");
                    fwrite($handle, $createTableSql . ";\n\n");

                    // Dump table data
                    $rows = DB::table($tableName)->get();
                    if ($rows->isNotEmpty()) {
                        fwrite($handle, "-- Dumping data for {$tableName}\n");
                        foreach ($rows->chunk(100) as $chunk) {
                            foreach ($chunk as $row) {
                                $values = array_map(function ($val) {
                                    if (is_null($val)) {
                                        return 'NULL';
                                    }
                                    return "'" . addslashes((string) $val) . "'";
                                }, (array) $row);

                                $sql = "INSERT INTO `{$tableName}` VALUES (" . implode(', ', $values) . ");\n";
                                fwrite($handle, $sql);
                            }
                        }
                        fwrite($handle, "\n");
                    }
                }
            }

            fwrite($handle, "SET FOREIGN_KEY_CHECKS=1;\n");
            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/plain',
        ]);
    }
}

