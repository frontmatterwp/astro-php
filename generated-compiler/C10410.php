<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10410 {
public static function f10410($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l5 = 0;
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = C9172::f9172($l2, $l3, unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1]);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = $l1 + 40; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l5 = ord($__astroCompiler_M[$t4]);
$t5 = ((($l5 & $l4) & 255) === 0);
if ($t5) { break 1; }
$l3 = 24;
break 2;
} while (false);
do {
$t6 = $l1 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l1 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = C9172::f9172($l2, $l3, unpack('V', $__astroCompiler_M, $t6)[1], unpack('V', $__astroCompiler_M, $t7)[1]);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$t10 = $l1 + 41; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l5 = ord($__astroCompiler_M[$t10]);
$t11 = ((($l5 & $l4) & 255) === 0);
if ($t11) { break 1; }
$l3 = 28;
break 2;
} while (false);
do {
$t12 = $l1 + 16; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l1 + 20; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = C9172::f9172($l2, $l3, unpack('V', $__astroCompiler_M, $t12)[1], unpack('V', $__astroCompiler_M, $t13)[1]);
$t15 = ($t14 === 0);
if ($t15) { break 1; }
$t16 = $l1 + 42; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$l5 = ord($__astroCompiler_M[$t16]);
$t17 = ((($l5 & $l4) & 255) === 0);
if ($t17) { break 1; }
$l3 = 32;
break 2;
} while (false);
$l5 = 0;
$t18 = C9172::f9172($l2, $l3, 1206323, 5);
$l3 = $t18;
$t19 = (($l4 & 5) === 0);
if ($t19) { break 2; }
$t20 = ($l3 === 0);
if ($t20) { break 2; }
$l5 = 4;
$l3 = 36;
} while (false);
$t21 = $l0 + 8; $t22 = $l5; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255);
$t23 = (($l1 + $l3) & 0xFFFFFFFF); if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = $l0 + 4; $t25 = unpack('g', $__astroCompiler_M, $t23)[1]; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
__stb($__astroCompiler_M, $t24, pack('g', $t25));
$l5 = 1;
} while (false);
$t26 = $l0; $t27 = $l5; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
