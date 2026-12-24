<?php
declare(strict_types=1);

use AstroPHP\Internal\Budget;
use AstroPHP\ParseLimits;
use AstroPHP\ResourceLimitException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

require_once __DIR__.'/../src/Parser.php';

final class BudgetTest extends TestCase
{
    protected function tearDown(): void { Budget::end(); }

    public function testReentryCannotResetActiveBudget(): void
    {
        Budget::begin(new ParseLimits(steps:1), false);
        try {
            Budget::begin(new ParseLimits(), false);
            self::fail('Expected reentry rejection');
        } catch (ResourceLimitException $e) {
            self::assertStringContainsString('Reentrant', $e->getMessage());
        }
        Budget::tick();
        $this->expectException(ResourceLimitException::class);
        $this->expectExceptionMessage('execution budget');
        Budget::tick();
    }

    public function testExactStepBoundaryAndRecovery(): void
    {
        Budget::begin(new ParseLimits(steps:2), false);
        Budget::tick(); Budget::tick();
        try { Budget::tick(); self::fail('Expected exhaustion'); }
        catch (ResourceLimitException $e) { self::assertStringContainsString('execution budget', $e->getMessage()); }
        Budget::end();
        Budget::begin(new ParseLimits(steps:1), false);
        Budget::tick();
        self::assertTrue(true);
    }

    public function testDepthBoundaryAndLeave(): void
    {
        Budget::begin(new ParseLimits(callDepth:2), false);
        Budget::enter(); Budget::enter(); Budget::leave(); Budget::enter();
        try { Budget::enter(); self::fail('Expected depth rejection'); }
        catch (ResourceLimitException $e) { self::assertStringContainsString('recursion limit', $e->getMessage()); }
        Budget::leave(); Budget::enter(); Budget::leave(); Budget::leave();
        self::assertTrue(true);
    }

    public function testDeadlineAndPeriodicCheckpoint(): void
    {
        Budget::begin(new ParseLimits(steps:257,milliseconds:1), false);
        usleep(10000);
        $this->expectException(ResourceLimitException::class);
        $this->expectExceptionMessage('time limit');
        Budget::tick();
    }

    public function testHostExecutionHeadroom(): void
    {
        $old=ini_get('max_execution_time');
        $saved=$_SERVER['REQUEST_TIME_FLOAT']??null;
        try {
            ini_set('max_execution_time','30');
            $_SERVER['REQUEST_TIME_FLOAT']=microtime(true)-60;
            $this->expectException(ResourceLimitException::class);
            $this->expectExceptionMessage('host execution headroom');
            Budget::begin(new ParseLimits(), false);
        } finally {
            ini_set('max_execution_time',(string)$old);
            if($saved===null)unset($_SERVER['REQUEST_TIME_FLOAT']);else $_SERVER['REQUEST_TIME_FLOAT']=$saved;
        }
    }

    public function testHeapAndOutputBounds(): void
    {
        Budget::begin(new ParseLimits(heapBytes:1179648,outputBytes:64), false);
        Budget::checkGrowth(1179648);
        Budget::checkOutput(64);
        foreach ([fn()=>Budget::checkGrowth(1179649),fn()=>Budget::checkGrowth(-1),fn()=>Budget::checkOutput(65),fn()=>Budget::checkOutput(-1)] as $op) {
            try {$op(); self::fail('Expected resource rejection');}
            catch(ResourceLimitException $e){self::assertNotEmpty($e->getMessage());}
        }
    }

    public function testInactiveBudgetRejected(): void
    {
        $this->expectException(LogicException::class);
        Budget::checkOutput(1);
    }

    public function testColdMemoryHeadroom(): void
    {
        $old=(string)ini_get('memory_limit');
        try {
            // Set a test-process limit slightly above its current allocation, never below it.
            $new=(string)(memory_get_usage(true)+2*1048576);
            self::assertNotFalse(ini_set('memory_limit',$new));
            $this->expectException(ResourceLimitException::class);
            $this->expectExceptionMessage('memory headroom');
            Budget::begin(new ParseLimits(),true);
        } finally {ini_set('memory_limit',$old);}
    }

    public function testCodeLoadBudgetChecksSizeAndState(): void
    {
        try { Budget::beforeCodeLoad(1); self::fail('Expected inactive budget'); }
        catch (LogicException $e) { self::assertNotEmpty($e->getMessage()); }
        Budget::begin(new ParseLimits(steps:1), false);
        Budget::beforeCodeLoad(1);
        Budget::tick();
        foreach ([-1,1048577] as $bytes) {
            try { Budget::beforeCodeLoad($bytes); self::fail('Expected invalid code size'); }
            catch (ResourceLimitException $e) { self::assertStringContainsString('code-load budget', $e->getMessage()); }
        }
        $this->expectException(ResourceLimitException::class);
        $this->expectExceptionMessage('execution budget');
        Budget::tick();
    }

    public function testCodeLoadReservesCompilerHeadroom(): void
    {
        $old=(string)ini_get('memory_limit');
        try {
            ini_set('memory_limit',(string)(memory_get_usage(true)+7*1048576));
            Budget::begin(new ParseLimits(),false);
            $this->expectException(ResourceLimitException::class);
            $this->expectExceptionMessage('memory headroom');
            Budget::beforeCodeLoad(1);
        } finally { ini_set('memory_limit',$old); }
    }

    #[DataProvider('invalidLimits')]
    public function testEveryHardBoundaryRejects(array $args): void
    {
        $this->expectException(InvalidArgumentException::class);
        new ParseLimits(...$args);
    }

    public static function invalidLimits(): iterable
    {
        yield 'negative input' => [['inputBytes'=>-1]];
        yield 'large input' => [['inputBytes'=>524289]];
        yield 'small heap' => [['heapBytes'=>1179647]];
        yield 'large heap' => [['heapBytes'=>4194305]];
        yield 'zero output' => [['outputBytes'=>0]];
        yield 'large output' => [['outputBytes'=>4194305]];
        yield 'zero depth' => [['callDepth'=>0]];
        yield 'large depth' => [['callDepth'=>513]];
        yield 'zero steps' => [['steps'=>0]];
        yield 'large steps' => [['steps'=>20000001]];
        yield 'zero time' => [['milliseconds'=>0]];
        yield 'large time' => [['milliseconds'=>5001]];
    }

    public function testExactLimitsAccepted(): void
    {
        $low=new ParseLimits(inputBytes:0,heapBytes:1179648,outputBytes:1,callDepth:1,steps:1,milliseconds:1);
        $high=new ParseLimits(inputBytes:524288,heapBytes:4194304,outputBytes:4194304,callDepth:512,steps:20000000,milliseconds:5000);
        self::assertSame(0,$low->inputBytes);
        self::assertSame(5000,$high->milliseconds);
    }
}
