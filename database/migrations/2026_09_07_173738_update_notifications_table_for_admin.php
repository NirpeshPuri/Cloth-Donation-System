<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateNotificationsTableForAdmin extends Migration
{
    public function up()
    {
        Schema::table('notifications', function (Blueprint $table) {
            // Make user_id nullable
            $table->unsignedBigInteger('user_id')->nullable()->change();

            // Add admin_id
            if (! Schema::hasColumn('notifications', 'admin_id')) {
                $table->unsignedBigInteger('admin_id')->nullable()->after('user_id');
            }

            // Add recipient_type
            if (! Schema::hasColumn('notifications', 'recipient_type')) {
                $table->enum('recipient_type', ['user', 'admin'])->default('user')->after('admin_id');
            }

            // Add foreign key for admin_id (if admins table exists)
            if (Schema::hasTable('admins')) {
                $table->foreign('admin_id')->references('id')->on('admins')->onDelete('cascade');
            }
            if (! Schema::hasColumn('notifications', 'type')) {
                $table->string('type')->default('general')->after('message');
            }
        });
    }

    public function down()
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->dropForeign(['admin_id']);
            $table->dropColumn(['admin_id', 'recipient_type']);
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
        });
    }
}
