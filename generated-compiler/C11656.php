<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11656 {
public static function f11656($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
$t0 = 0 + 1281696; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 1281696);
if ($t1) { break 1; }
$t2 = C11655::f11655(1281696);
} while (false);
do {
$t3 = 68 + 1281696; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = unpack('V', $__astroCompiler_M, $t3)[1];
if ($t4) { break 1; }
$t5 = 68 + 1281696; $t6 = 1280624; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
} while (false);
$t7 = C11665::f11665(1281136);
$l2 = ($l1) ? $l1 : 435;
$t8 = 0 + 1281168; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l3 = unpack('V', $__astroCompiler_M, $t8)[1];
$l1 = $l3;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$l4 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t9 = $l4 + 1281184; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = unpack('V', $__astroCompiler_M, $t9)[1];
if ($t10) { break 1; }
$t11 = $l0; $t12 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = (($l4 + 1281184) & 0xFFFFFFFF); $t14 = $l2; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$l4 = 0;
$t15 = 0 + 1281168; $t16 = $l1; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
break 3;
} while (false);
$l1 = (($l1 + 1) & 0xFFFFFFFF) & 127;
$t17 = ($l1 !== $l3);
if ($t17) { continue 1; }
break;
}
$l4 = 6;
} while (false);
$t18 = C11662::f11662(1281136);
return $l4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
