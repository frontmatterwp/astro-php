<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3664 {
public static function f3664($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = C3601::f3601($l1, $l2);
$l5 = $t1;
C3665::f3665(($l3 + 24) & 0xFFFFFFFF, $l1);
$t2 = $l3 + 28; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l6 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l3 + 24; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l7 = ord($__astroCompiler_M[$t3]);
do {
do {
$t4 = $l5;
if ($t4) { break 1; }
$t5 = $l1 + 296; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = (($l2 & 255) !== ((ord($__astroCompiler_M[$t5])) & 255));
if ($t6) { break 2; }
} while (false);
$t7 = $l1 + 544; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C1155::f1155(($l3 + 32) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t7)[1], $l7, $l6);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t8 = C3601::f3601($l1, $l2);
$t9 = $t8;
if ($t9) { break 1; }
$t10 = $l1 + 548; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l6 = unpack('V', $__astroCompiler_M, $t10)[1];
do {
do {
$l2 = $l2 & 255;
$t11 = ($l2 === 92);
if ($t11) { break 1; }
$t12 = ($l2 === 119);
if ($t12) { break 2; }
C11753::f11753(1113514, 40, 1113556);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t13 = $l1 + 544; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
C3662::f3662(($l3 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t13)[1], $l4, $l6, ($l3 + 32) & 0xFFFFFFFF);
$l7 = 21;
$t14 = $l3 + 12; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l6 = unpack('V', $__astroCompiler_M, $t14)[1];
break 4;
} while (false);
$t15 = $l1 + 544; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
C3663::f3663(($l3 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t15)[1], $l4, $l6, ($l3 + 32) & 0xFFFFFFFF);
$l7 = 33;
$t16 = $l3 + 20; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l6 = unpack('V', $__astroCompiler_M, $t16)[1];
break 3;
} while (false);
C3665::f3665($l3, $l1);
$t17 = $l3; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$t18 = $l3 + 4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C3555::f3555(($l3 + 32) & 0xFFFFFFFF, ord($__astroCompiler_M[$t17]), unpack('V', $__astroCompiler_M, $t18)[1]);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t19 = $l0; $t20 = $l7; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255);
$t21 = $l0 + 4; $t22 = $l6; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
