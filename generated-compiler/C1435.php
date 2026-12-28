<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1435 {
public static function f1435($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l4 = ($l1 + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = $l3 + 28; $t1 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C1187::f1187(($l3 + 16) & 0xFFFFFFFF, $l4);
$t2 = $l3 + 16; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l5 = ord($__astroCompiler_M[$t2]);
$t3 = ($l5 === 255);
if ($t3) { break 2; }
$t4 = $l3 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C1436::f1436(($l3 + 8) & 0xFFFFFFFF, ($l3 + 28) & 0xFFFFFFFF, $l5, unpack('V', $__astroCompiler_M, $t4)[1]);
$t5 = $l3 + 8; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l5 = ord($__astroCompiler_M[$t5]);
$t6 = ($l5 === 255);
if ($t6) { continue 1; }
break;
}
$t7 = $l3 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l6 = unpack('V', $__astroCompiler_M, $t7)[1];
do {
$t8 = $l0 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l7 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l0 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = ($l7 !== (unpack('V', $__astroCompiler_M, $t9)[1]));
if ($t10) { break 1; }
C1437::f1437($l0, $l3);
} while (false);
$t11 = $l0 + 4; $t12 = ($l7 + 1) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l7 = ((unpack('V', $__astroCompiler_M, $t13)[1]) + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t14 = $l7 + 4; $t15 = $l6; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l7; $t17 = $l5; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255);
continue 2;
} while (false);
break;
}
C1363::f1363($l4);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
