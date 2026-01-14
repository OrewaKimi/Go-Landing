<?php

/**
 * IDE Helper for Laravel Framework
 * This file provides type hints for intelephense
 */

namespace Illuminate\Database {

    class Seeder
    {
        /**
         * Run the database seeds.
         *
         * @return void
         */
        public function run() {}

        /**
         * Run the given callable without firing any model events.
         *
         * @param  callable  $callback
         * @return mixed
         */
        public static function withoutModelEvents(callable $callback) {
            return $callback();
        }
    }

}