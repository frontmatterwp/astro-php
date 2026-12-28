<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3829 {
public static function f3829($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = 107;
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l2 === $l3);
if ($t2) { break 1; }
do {
do {
do {
do {
$t3 = $l2; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l4 = ord($__astroCompiler_M[$t3]);
$t4 = ($l4 + 4294967236) & 0xFFFFFFFF;
if ($t4 === 0) { break 2; } elseif ($t4 === 1) { break 3; } else { break 1; }
} while (false);
$t5 = ($l4 !== 33);
if ($t5) { break 4; }
$t6 = C7186::f7186($l2, ($l3 - $l2) & 0xFFFFFFFF, 1114588, 3);
$t7 = ($t6 === 0);
if ($t7) { break 4; }
$t8 = $l0 + 212; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l2 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = C7114::f7114($l2);
$t10 = $t9;
if ($t10) { break 4; }
$t11 = C7115::f7115($l2);
$t12 = $t11;
if ($t12) { break 3; }
C4477::f4477($l0, 4);
$s0 = 255;
return $s0;
} while (false);
$t13 = C3776::f3776($l0);
$l1 = 135;
$t14 = $l0 + 56; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l2 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l0 + 52; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = ($l2 === (unpack('V', $__astroCompiler_M, $t15)[1]));
if ($t16) { break 3; }
$t17 = $l2; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$t18 = ((ord($__astroCompiler_M[$t17])) !== 61);
if ($t18) { break 3; }
$t19 = $l0 + 56; $t20 = ($l2 + 1) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$s0 = 136;
return $s0;
} while (false);
$t21 = C3776::f3776($l0);
$l1 = 111;
break 2;
} while (false);
$t22 = $l0 + 73; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = ((ord($__astroCompiler_M[$t22])) !== 1);
if ($t23) { break 1; }
$t24 = $l0 + 64; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = ($l0 + 152) & 0xFFFFFFFF;
$l0 = unpack('V', $__astroCompiler_M, $t24)[1];
$t26 = C4478::f4478($l0, ($l0 + 4) & 0xFFFFFFFF);
C3573::f3573($t25, $t26);
$s0 = 255;
return $s0;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
