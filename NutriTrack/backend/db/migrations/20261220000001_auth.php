<?php
use Phinx\Migration\AbstractMigration;
final class Auth extends AbstractMigration
{
    public function up(): void
    {
        if (!$this->table('users')->hasColumn('role')) {
            $this->execute(file_get_contents(__DIR__.'/../../../database/upgrade.sql'));
        }
    }
}
