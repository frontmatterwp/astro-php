<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4796 {
public static function f4796($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l6 = 0;
$l6 = __mul32($l2, 52);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = ($l6 === 0);
if ($t0) { break 2; }
C4879::f4879($l1, $l0, $l6);
$l6 = ($l6 + 4294967244) & 0xFFFFFFFF;
$l1 = ($l1 + 52) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t1 = ($l4 === 0);
if ($t1) { break 1; }
do {
do {
$t2 = $l2;
if ($t2) { break 1; }
$t3 = $l0 + 217; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = (ord($__astroCompiler_M[$t3])) & 1;
if ($t4) { break 1; }
$t5 = $l3; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = ((ord($__astroCompiler_M[$t5])) !== 6);
if ($t6) { break 1; }
$t7 = $l3 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = C6160::f6160(((unpack('V', $__astroCompiler_M, $t7)[1]) + 8) & 0xFFFFFFFF);
$l6 = $t8;
$t9 = $l6; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ((ord($__astroCompiler_M[$t9])) !== 5);
if ($t10) { break 1; }
$l1 = ($l0 + 160) & 0xFFFFFFFF;
C4747::f4747($l1, 40);
C4759::f4759($l6, $l0, 0, $l5);
C4747::f4747($l1, 41);
C4880::f4880($l0);
break 2;
} while (false);
C4742::f4742($l3, $l0, $l5);
} while (false);
$l1 = ($l3 + 8) & 0xFFFFFFFF;
$l6 = ((($l4 << (3 & 31)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t11 = ($l6 === 0);
if ($t11) { break 2; }
C4741::f4741($l0);
C4742::f4742($l1, $l0, $l5);
$l6 = ($l6 + 4294967288) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
