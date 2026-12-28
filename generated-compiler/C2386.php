<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2386 {
public static function f2386($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l0 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
do {
do {
do {
$t2 = $l1; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) === 0);
if ($t3) { break 1; }
$l4 = 8;
break 2;
} while (false);
$t4 = $l3 + 76; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ord($__astroCompiler_M[$t4]);
if ($t5) { break 2; }
$l4 = 44;
} while (false);
$l1 = 1;
$t6 = $l0; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l5 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l5 + 36; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = ord($__astroCompiler_M[$t7]);
if ($t8) { break 2; }
$t9 = $l0 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l0 = ((unpack('V', $__astroCompiler_M, $t9)[1]) + 224) & 0xFFFFFFFF;
$l4 = ($l3 + $l4) & 0xFFFFFFFF;
$t10 = C2561::f2561($l4);
$l3 = $t10;
$t11 = C2567::f2567($l0, $l3);
$t12 = $t11 & 39979;
if ($t12) { break 1; }
C5705::f5705(($l2 + 4) & 0xFFFFFFFF, $l0, $l3);
$t13 = C2469::f2469(($l2 + 4) & 0xFFFFFFFF);
$t14 = $t13;
if ($t14) { break 2; }
$t15 = $l4 + 8; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$t16 = $l2 + 4; $t17 = unpack('P', $__astroCompiler_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
do {
$t18 = $l5 + 38; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$t19 = ((ord($__astroCompiler_M[$t18])) === 0);
if ($t19) { break 1; }
$t20 = C2627::f2627(($l2 + 4) & 0xFFFFFFFF, ($l5 + 12) & 0xFFFFFFFF);
$t21 = ($t20 === 0);
if ($t21) { break 1; }
$l1 = 1;
break 3;
} while (false);
$t22 = $l5 + 39; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = ((ord($__astroCompiler_M[$t22])) === 0);
if ($t23) { break 1; }
$t24 = C2627::f2627(($l2 + 4) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF);
$l1 = $t24;
break 2;
} while (false);
$l1 = 0;
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
