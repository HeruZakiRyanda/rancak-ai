
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel chat_messages sudah tersedia di database.
    }

    public function down(): void
    {
        // Tabel tidak dihapus karena sudah ada sebelumnya.
    }
};
