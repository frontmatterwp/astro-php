<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C888 {
public static function f888($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l5 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = $l5 + 12; $t1 = $l3; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5 + 8; $t3 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
do {
do {
do {
do {
do {
do {
$t4 = ($l4 > $l1);
if ($t4) { break 1; }
$t5 = ($l4 === 0);
if ($t5) { break 3; }
$l6 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$l7 = 4294967295;
$l8 = $l0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t6 = ($l6 === 0);
if ($t6) { break 2; }
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
$t7 = $l8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l9 = unpack('V', $__astroCompiler_M, $t7)[1];
$l8 = ($l8 + 4) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t8 = C744::f744(($l5 + 8) & 0xFFFFFFFF, $l7, $l9);
$t9 = $t8;
if ($t9) { continue 1; }
break 5;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = ((($l4 << (2 & 31)) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l6 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l8 = ($l8 + 4294967292) & 0xFFFFFFFF;
$t10 = ($l8 === 0);
if ($t10) { break 4; }
$t11 = ($l3 === $l6);
if ($t11) { break 3; }
$l7 = ($l2 + $l6) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t12 = $l7; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ((ord($__astroCompiler_M[$t12])) === 0);
if ($t13) { continue 1; }
break;
}
$l10 = 1;
break 4;
} while (false);
C11770::f11770(0, $l4, $l1, 1088188);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l3, $l3, 1083388);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = ($l4 + 1) & 0xFFFFFFFF;
$t14 = ($l4 >= $l1);
if ($t14) { break 2; }
$l10 = 0;
$t15 = ($l1 === $l11);
if ($t15) { break 1; }
$l8 = ($l0 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l6 = ((((($l1 << (2 & 31)) & 0xFFFFFFFF) - (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l7 = $l4;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t16 = $l6;
if ($t16) { break 1; }
$l8 = ((($l1 << (2 & 31)) & 0xFFFFFFFF) - (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l6 = $l11;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l8 = ($l8 + 4294967292) & 0xFFFFFFFF;
$l10 = (int)(($l8 !== 0));
$t17 = ($l8 === 0);
if ($t17) { break 4; }
$t18 = ($l6 >= $l3);
if ($t18) { break 6; }
$l7 = ($l2 + $l6) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t19 = $l7; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = ((ord($__astroCompiler_M[$t19])) === 0);
if ($t20) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
$t21 = $l8; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l9 = unpack('V', $__astroCompiler_M, $t21)[1];
$l8 = ($l8 + 4) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t22 = C744::f744(($l5 + 8) & 0xFFFFFFFF, $l7, $l9);
$t23 = $t22;
if ($t23) { continue 1; }
break;
}
} while (false);
$__astroCompiler_G0 = ($l5 + 16) & 0xFFFFFFFF;
$s0 = $l10;
return $s0;
} while (false);
C11770::f11770($l11, $l1, $l1, 1088204);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779((($l3 > $l11)) ? $l3 : $l11, $l3, 1083404);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
