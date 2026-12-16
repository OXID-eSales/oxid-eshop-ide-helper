<?php

/**
 * Copyright © OXID eSales AG. All rights reserved.
 * See LICENSE file for license details.
 */

declare(strict_types=1);

namespace OxidEsales\EshopIdeHelper\tests\Unit;

use OxidEsales\EshopIdeHelper\Core\DirectoryScanner;
use OxidEsales\EshopIdeHelper\tests\TemporaryDirectoryTrait;
use PHPUnit\Framework\TestCase;

final class DirectoryScannerTest extends TestCase
{
    use TemporaryDirectoryTrait;

    protected string $rootPath;

    protected function setUp(): void
    {
        $this->rootPath = $this->createTemporaryDirectory();
    }

    /**
     * Test case that provided directory does not exist.
     */
    public function testScanNotExistingDirectory(): void
    {
        $scanner = new DirectoryScanner(uniqid(), $this->rootPath . uniqid());
        $this->assertEmpty($scanner->getFilePaths());
    }

    /**
     * Test case that provided file does not exist.
     */
    public function testScanFileNameNotSet(): void
    {
        $scanner = new DirectoryScanner(uniqid(), $this->rootPath);
        $this->assertEmpty($scanner->getFilePaths());
    }

    /**
     * Test success case.
     */
    public function testScanForFilesSuccess(): void
    {
        $fileName = uniqid();
        $this->createDirectoryStructure($this->rootPath, [$fileName => '']);

        $scanner = new DirectoryScanner($fileName, $this->rootPath);
        $this->assertCount(1, $scanner->getFilePaths());
    }

    public function testHiddenDirectoriesAreSkipped(): void
    {
        $fileName = uniqid();
        $this->createDirectoryStructure($this->rootPath, ['.' . uniqid() => [$fileName => '']]);

        $scanner = new DirectoryScanner($fileName, $this->rootPath);
        $this->assertEmpty($scanner->getFilePaths());
    }

    public function testHiddenFilesAreSkipped(): void
    {
        $HiddenFileName = '.' . uniqid();
        $this->createDirectoryStructure($this->rootPath, [$HiddenFileName => '']);

        $scanner = new DirectoryScanner($HiddenFileName, $this->rootPath);
        $this->assertEmpty($scanner->getFilePaths());
    }
}
