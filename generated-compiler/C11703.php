<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11703 {
public static function f11703($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
do {
do {
do {
$l2 = $l1 & 255;
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$t1 = (($l0 & 3) === 0);
if ($t1) { break 3; }
do {
$t2 = $l0; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l3 = ord($__astroCompiler_M[$t2]);
$t3 = $l3;
if ($t3) { break 1; }
$s0 = $l0;
return $s0;
} while (false);
$t4 = ($l3 !== ($l1 & 255));
if ($t4) { break 2; }
$s0 = $l0;
return $s0;
} while (false);
$t5 = C11711::f11711($l0);
$s0 = ($l0 + $t5) & 0xFFFFFFFF;
return $s0;
} while (false);
do {
$l3 = ($l0 + 1) & 0xFFFFFFFF;
$t6 = $l3 & 3;
if ($t6) { break 1; }
$l0 = $l3;
break 2;
} while (false);
$t7 = $l3; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l4 = ord($__astroCompiler_M[$t7]);
$t8 = ($l4 === 0);
if ($t8) { break 2; }
$t9 = ($l4 === ($l1 & 255));
if ($t9) { break 2; }
do {
$l3 = ($l0 + 2) & 0xFFFFFFFF;
$t10 = $l3 & 3;
if ($t10) { break 1; }
$l0 = $l3;
break 2;
} while (false);
$t11 = $l3; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$l4 = ord($__astroCompiler_M[$t11]);
$t12 = ($l4 === 0);
if ($t12) { break 2; }
$t13 = ($l4 === ($l1 & 255));
if ($t13) { break 2; }
do {
$l3 = ($l0 + 3) & 0xFFFFFFFF;
$t14 = $l3 & 3;
if ($t14) { break 1; }
$l0 = $l3;
break 2;
} while (false);
$t15 = $l3; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$l4 = ord($__astroCompiler_M[$t15]);
$t16 = ($l4 === 0);
if ($t16) { break 2; }
$t17 = ($l4 === ($l1 & 255));
if ($t17) { break 2; }
$l0 = ($l0 + 4) & 0xFFFFFFFF;
} while (false);
do {
$t18 = $l0; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l3 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = (((((16843008 - $l3) & 0xFFFFFFFF) | $l3) & 2155905152) !== 2155905152);
if ($t19) { break 1; }
$l2 = __mul32($l2, 16843009);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l3 = $l3 ^ $l2;
$t20 = (((((16843008 - $l3) & 0xFFFFFFFF) | $l3) & 2155905152) !== 2155905152);
if ($t20) { break 2; }
$l0 = ($l0 + 4) & 0xFFFFFFFF;
$t21 = $l0; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l3 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = (((((16843008 - $l3) & 0xFFFFFFFF) | $l3) & 2155905152) === 2155905152);
if ($t22) { continue 1; }
break;
}
} while (false);
$l3 = ($l0 + 4294967295) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t23 = $l3; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$l0 = ord($__astroCompiler_M[$t23]);
$t24 = ($l0 === 0);
if ($t24) { break 2; }
$t25 = ($l0 !== ($l1 & 255));
if ($t25) { continue 1; }
break;
}
} while (false);
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
