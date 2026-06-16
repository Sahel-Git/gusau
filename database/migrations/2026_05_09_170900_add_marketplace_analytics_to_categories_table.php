<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->unsignedBigInteger('views_count')->default(0);
            $table->unsignedBigInteger('weekly_views')->default(0);
            $table->unsignedBigInteger('monthly_views')->default(0);
            
            $table->unsignedBigInteger('completed_orders_count')->default(0);
            
            $table->decimal('popularity_score', 12, 2)->default(0);
            
            $table->timestamp('last_activity_at')->nullable();

            $table->index('views_count');
            $table->index('weekly_views');
            $table->index('monthly_views');
            $table->index('popularity_score');
            $table->index('last_activity_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropIndex(['views_count']);
            $table->dropIndex(['weekly_views']);
            $table->dropIndex(['monthly_views']);
            $table->dropIndex(['popularity_score']);
            $table->dropIndex(['last_activity_at']);
            
            $table->dropColumn([
                'views_count',
                'weekly_views',
                'monthly_views',
                'completed_orders_count',
                'popularity_score',
                'last_activity_at'
            ]);
        });
    }
};
