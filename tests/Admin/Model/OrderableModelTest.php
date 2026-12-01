<?php

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use SleepingOwl\Admin\Traits\OrderableModel;

class OrderableModelTest extends TestCase
{
    public function test_model_boots_without_registering_a_restore_listener(): void
    {
        $model = new class extends Model
        {
            use OrderableModel;
        };

        $this->assertFalse($this->app['events']->hasListeners('eloquent.restoring: '.get_class($model)));
    }

    public function test_soft_deleting_model_registers_a_restore_listener(): void
    {
        $model = new class extends Model
        {
            use OrderableModel, SoftDeletes;
        };

        $this->assertTrue($this->app['events']->hasListeners('eloquent.restoring: '.get_class($model)));
    }
}
