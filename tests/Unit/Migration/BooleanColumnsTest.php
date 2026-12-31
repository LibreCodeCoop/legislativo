<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 LibreCode
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Legislativo\Tests\Unit\Migration;

use PHPUnit\Framework\TestCase;

/**
 * O Nextcloud 32 recusa a instalação quando uma coluna booleana é obrigatória.
 */
class BooleanColumnsTest extends TestCase {
	public function testBooleanColumnsAreNullable(): void {
		$files = glob(__DIR__ . '/../../../lib/Migration/Version*.php') ?: [];
		$found = 0;

		foreach ($files as $file) {
			preg_match_all('/Types::BOOLEAN\s*,\s*\[([^\]]*)\]/', (string)file_get_contents($file), $matches);
			foreach ($matches[1] as $options) {
				$found++;
				$this->assertMatchesRegularExpression("/'notnull'\s*=>\s*false/", $options, basename($file));
			}
		}

		$this->assertGreaterThan(0, $found);
	}
}
