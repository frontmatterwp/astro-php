<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4191 {
public static function f4191($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroCompiler_G0 - 144) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
C3612::f3612(($l3 + 64) & 0xFFFFFFFF, $l1);
C3604::f3604($l1);
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l5 = ord($__astroCompiler_M[$t1]);
do {
do {
do {
do {
$t2 = $l2 & 255;
if ($t2) { break 1; }
$t3 = C4192::f4192($l5);
$t4 = $t3;
if ($t4) { break 2; }
} while (false);
C3614::f3614($l1, ($l3 + 64) & 0xFFFFFFFF);
do {
$t5 = C4171::f4171($l5);
$t6 = $t5;
if ($t6) { break 1; }
$t7 = C4149::f4149($l5);
$t8 = ($t7 === 0);
if ($t8) { break 3; }
} while (false);
C3583::f3583(($l3 + 16) & 0xFFFFFFFF, $l1);
$t9 = $l3 + 16; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = $l3 + 20; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
C4193::f4193(($l3 + 8) & 0xFFFFFFFF, $l1, $l4, ord($__astroCompiler_M[$t9]), unpack('V', $__astroCompiler_M, $t10)[1]);
$l1 = 6;
$t11 = $l3 + 12; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l5 = unpack('V', $__astroCompiler_M, $t11)[1];
break 3;
} while (false);
C4194::f4194($l3, $l1, $l4, 1, 0);
$t12 = $l3 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l5 = unpack('V', $__astroCompiler_M, $t12)[1];
C3642::f3642(($l3 + 64) & 0xFFFFFFFF);
$l1 = 32;
break 2;
} while (false);
do {
do {
do {
$l6 = (($l5 & 255) + 4294967195) & 0xFFFFFFFF;
$t13 = ($l6 > 28);
if ($t13) { break 1; }
$t14 = ((1 << ($l6 & 31)) & 0xFFFFFFFF) & 268435969;
if ($t14) { break 2; }
} while (false);
do {
do {
$t15 = $l2 & 255;
if ($t15) { break 1; }
$t16 = (($l5 & 255) !== 134);
if ($t16) { break 2; }
break 4;
} while (false);
$t17 = (($l5 & 255) !== 108);
if ($t17) { break 3; }
} while (false);
C3604::f3604($l1);
C4194::f4194(($l3 + 40) & 0xFFFFFFFF, $l1, $l4, 1, $l2);
$l1 = 32;
$t18 = $l3 + 44; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l5 = unpack('V', $__astroCompiler_M, $t18)[1];
break 3;
} while (false);
C4047::f4047(($l3 + 56) & 0xFFFFFFFF, $l1);
$t19 = $l3 + 56; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = $l3 + 60; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
C4193::f4193(($l3 + 48) & 0xFFFFFFFF, $l1, $l4, ord($__astroCompiler_M[$t19]), unpack('V', $__astroCompiler_M, $t20)[1]);
$l1 = 6;
$t21 = $l3 + 52; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l5 = unpack('V', $__astroCompiler_M, $t21)[1];
break 2;
} while (false);
C4117::f4117(($l3 + 32) & 0xFFFFFFFF, $l1);
$t22 = $l3 + 36; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
C4193::f4193(($l3 + 24) & 0xFFFFFFFF, $l1, $l4, 7, unpack('V', $__astroCompiler_M, $t22)[1]);
$l1 = 6;
$t23 = $l3 + 28; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l5 = unpack('V', $__astroCompiler_M, $t23)[1];
} while (false);
$t24 = $l0 + 4; $t25 = $l5; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l0; $t27 = $l1; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255);
$__astroCompiler_G0 = ($l3 + 144) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
