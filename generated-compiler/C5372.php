<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5372 {
public static function f5372($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = C5691::f5691(unpack('V', $__astroCompiler_M, $t1)[1], unpack('V', $__astroCompiler_M, $t2)[1], $l3);
$l4 = $t4;
$t5 = $l4 + 12; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l1 = ord($__astroCompiler_M[$t5]);
$t6 = (($l1 & 27) !== 16);
if ($t6) { break 1; }
$t7 = $l0 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = (unpack('V', $__astroCompiler_M, $t7)[1]); if ($t8 < 0 || $t8 + 2 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8]) | (ord($__astroCompiler_M[$t8 + 1]) << 8))) & 52416;
if ($t9) { break 1; }
$l5 = 1;
break 2;
} while (false);
do {
do {
$l6 = $l1 & 3;
$t10 = ($l6 === 0);
if ($t10) { break 1; }
$t11 = $l0 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = (unpack('V', $__astroCompiler_M, $t11)[1]); if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l7 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l7 & 40043;
if ($t13) { break 2; }
} while (false);
do {
$t14 = (($l1 & 4) === 0);
if ($t14) { break 1; }
$t15 = $l0 + 4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = (unpack('V', $__astroCompiler_M, $t15)[1]); if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l7 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l7 & 65480;
if ($t17) { break 2; }
} while (false);
$l5 = 1;
$t18 = (($l1 & 8) === 0);
if ($t18) { break 2; }
$t19 = $l0 + 4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = (unpack('V', $__astroCompiler_M, $t19)[1]); if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l7 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = (($l7 & 40171) === 0);
if ($t21) { break 2; }
} while (false);
$t22 = $l4 + 12; $t23 = ($l6) ? (($l7 & 40043) ? ($l1 & 251) : 4) : 4; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255);
$t24 = $l0 + 8; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = (unpack('V', $__astroCompiler_M, $t24)[1]); if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l0 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l4 + 8; $t27 = $l0; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
C5692::f5692($l2, $l0, $l3);
$s0 = 0;
return $s0;
} while (false);
return $l5;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
