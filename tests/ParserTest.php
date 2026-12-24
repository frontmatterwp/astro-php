<?php
declare(strict_types=1);

use AstroPHP\Parser;
use AstroPHP\ParseLimits;
use AstroPHP\ResourceLimitException;
use PHPUnit\Framework\TestCase;

require_once __DIR__.'/../src/Parser.php';

final class ParserTest extends TestCase
{
    public function testSmallAstMatches(): void
    {
        $parser=new Parser();
        $result=json_decode($parser->parse('<h1>Hello</h1>'),true,512,JSON_THROW_ON_ERROR);
        self::assertSame('AstroRoot',$result['ast']['type']);
        self::assertSame('h1',$result['ast']['body'][0]['openingElement']['name']['name']);
        self::assertSame([],$result['diagnostics']);
    }
    public function testBudgetRejectionAndRecovery(): void
    {
        $p=new Parser();$expected=$p->parse('<p>hello</p>');
        foreach([new ParseLimits(inputBytes:1),new ParseLimits(outputBytes:1),new ParseLimits(steps:1),new ParseLimits(callDepth:1)] as $limit){
            try{$p->parse('<p>hello</p>',$limit);self::fail('expected rejection');}
            catch(ResourceLimitException $e){self::assertNotEmpty($e->getMessage());}
            self::assertSame($expected,$p->parse('<p>hello</p>'));
        }
    }
    public function testInvalidUtf8(): void
    {
        $this->expectException(InvalidArgumentException::class);(new Parser())->parse("\xff");
    }
    public function testInvalidLimit(): void
    {
        $this->expectException(InvalidArgumentException::class);new ParseLimits(heapBytes:4194305);
    }
    public function testGlobalIsolation(): void
    {
        $GLOBALS['__hbM']='other parser';$GLOBALS['__hbT']=['x'];
        (new Parser())->parse('<p>x</p>');
        self::assertSame('other parser',$GLOBALS['__hbM']);self::assertSame(['x'],$GLOBALS['__hbT']);
        self::assertSame('',$GLOBALS['__astroPHP_M']);self::assertSame(0,$GLOBALS['__astroPHP_N']);
    }
}
