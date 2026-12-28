<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11704 {
public static function f11704($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
do {
do {
do {
$t0 = ((($l1 ^ $l0) & 3) === 0);
if ($t0) { break 1; }
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l2 = ord($__astroCompiler_M[$t1]);
break 2;
} while (false);
do {
$t2 = (($l1 & 3) === 0);
if ($t2) { break 1; }
$t3 = $l1; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l2 = ord($__astroCompiler_M[$t3]);
$t4 = $l0; $t5 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
do {
$t6 = $l2;
if ($t6) { break 1; }
$s0 = $l0;
return $s0;
} while (false);
$l3 = ($l0 + 1) & 0xFFFFFFFF;
do {
$l2 = ($l1 + 1) & 0xFFFFFFFF;
$t7 = $l2 & 3;
if ($t7) { break 1; }
$l0 = $l3;
$l1 = $l2;
break 2;
} while (false);
$t8 = $l2; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l2 = ord($__astroCompiler_M[$t8]);
$t9 = $l3; $t10 = $l2; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
$t11 = ($l2 === 0);
if ($t11) { break 3; }
$l3 = ($l0 + 2) & 0xFFFFFFFF;
do {
$l2 = ($l1 + 2) & 0xFFFFFFFF;
$t12 = $l2 & 3;
if ($t12) { break 1; }
$l0 = $l3;
$l1 = $l2;
break 2;
} while (false);
$t13 = $l2; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l2 = ord($__astroCompiler_M[$t13]);
$t14 = $l3; $t15 = $l2; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255);
$t16 = ($l2 === 0);
if ($t16) { break 3; }
$l3 = ($l0 + 3) & 0xFFFFFFFF;
do {
$l2 = ($l1 + 3) & 0xFFFFFFFF;
$t17 = $l2 & 3;
if ($t17) { break 1; }
$l0 = $l3;
$l1 = $l2;
break 2;
} while (false);
$t18 = $l2; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$l2 = ord($__astroCompiler_M[$t18]);
$t19 = $l3; $t20 = $l2; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255);
$t21 = ($l2 === 0);
if ($t21) { break 3; }
$l0 = ($l0 + 4) & 0xFFFFFFFF;
$l1 = ($l1 + 4) & 0xFFFFFFFF;
} while (false);
$t22 = $l1; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l2 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = (((((16843008 - $l2) & 0xFFFFFFFF) | $l2) & 2155905152) !== 2155905152);
if ($t23) { break 1; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t24 = $l0; $t25 = $l2; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$l0 = ($l0 + 4) & 0xFFFFFFFF;
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$t26 = $l1; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l2 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = (((((16843008 - $l2) & 0xFFFFFFFF) | $l2) & 2155905152) === 2155905152);
if ($t27) { continue 1; }
break;
}
} while (false);
$t28 = $l0; $t29 = $l2; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255);
do {
$t30 = $l2 & 255;
if ($t30) { break 1; }
$s0 = $l0;
return $s0;
} while (false);
$l2 = ($l1 + 1) & 0xFFFFFFFF;
$l3 = $l0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t31 = $l2; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$l0 = ord($__astroCompiler_M[$t31]);
$t32 = $l3; $t33 = $l0; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t34 = $l0;
if ($t34) { continue 1; }
break;
}
} while (false);
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
