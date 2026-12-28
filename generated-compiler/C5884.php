<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5884 {
public static function f5884($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l0 + 44) & 0xFFFFFFFF);
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = __mul32((unpack('V', $__astroCompiler_M, $t0)[1]), 28);
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = ((unpack('V', $__astroCompiler_M, $t1)[1]) + 16) & 0xFFFFFFFF;
$l5 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t2 = ($l3 === 0);
if ($t2) { break 1; }
do {
$t3 = $l4; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) === 255);
if ($t4) { break 1; }
$t5 = C6160::f6160($l4);
$t6 = $t5; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l5 = ((__shru64(281474708258683, (ord($__astroCompiler_M[$t6])))) & 0xFFFFFFFF);
break 3;
} while (false);
$l6 = $l5 & 1;
$l5 = 0;
$t7 = ($l6 === 0);
if ($t7) { break 2; }
$t8 = (($l4 + 4294967284) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l5 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = (($l4 + 4294967280) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l6 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = C5313::f5313(1152032, 34);
$t11 = C6877::f6877($t10, $l6, $l5);
C5648::f5648($l1, $t11);
$l5 = 1;
break 2;
} while (false);
C5878::f5878(($l0 + 8) & 0xFFFFFFFF, $l1, 1150492, 4);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
$l3 = ($l3 + 4294967268) & 0xFFFFFFFF;
$l4 = ($l4 + 28) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
