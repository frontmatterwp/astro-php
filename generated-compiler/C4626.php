<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4626 {
public static function f4626($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l6 = unpack('P', $__astroCompiler_M, $t0)[1];
C4590::f4590(($l2 + 28) & 0xFFFFFFFF, $l1);
do {
do {
do {
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) === 101);
if ($t2) { break 1; }
$t3 = $l1 + 312; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = unpack('V', $__astroCompiler_M, $t3)[1];
if ($t4) { break 2; }
$t5 = $l2 + 40; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l3 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l2 + 24; $t7 = $l3; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2 + 36; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l4 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l2 + 20; $t10 = $l4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = ($l3 === 0);
if ($t11) { break 3; }
do {
$t12 = $l4; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = (((((ord($__astroCompiler_M[$t12])) + 4294967199) & 0xFFFFFFFF) & 255) < 26);
if ($t13) { break 1; }
$t14 = C3508::f3508($l4, $l3, 45);
$t15 = ($t14 === 0);
if ($t15) { break 5; }
} while (false);
do {
$t16 = C3936::f3936(($l2 + 20) & 0xFFFFFFFF, 1117468);
$t17 = $t16;
if ($t17) { break 1; }
$l5 = 0;
$t18 = C3680::f3680($l1, ($l2 + 28) & 0xFFFFFFFF);
$l1 = $t18;
break 6;
} while (false);
$l5 = 4;
$t19 = $l1 + 544; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = $l2 + 28; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l2 + 32; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = C4088::f4088(unpack('V', $__astroCompiler_M, $t19)[1], unpack('V', $__astroCompiler_M, $t20)[1], unpack('V', $__astroCompiler_M, $t21)[1]);
$l1 = $t22;
break 5;
} while (false);
$l5 = 3;
$t23 = C4592::f4592($l1, ($l6 & 0xFFFFFFFF), ($l2 + 28) & 0xFFFFFFFF);
$l1 = $t23;
break 4;
} while (false);
$t24 = $l1 + 544; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
C6690::f6690(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t24)[1]);
$t25 = $l2 + 12; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l1 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l2 + 8; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$l5 = ord($__astroCompiler_M[$t26]);
break 3;
} while (false);
C11779::f11779(0, 0, 1117692);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 1;
$t27 = $l1 + 544; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = $l2 + 28; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = $l2 + 32; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = C3674::f3674(unpack('V', $__astroCompiler_M, $t27)[1], unpack('V', $__astroCompiler_M, $t28)[1], unpack('V', $__astroCompiler_M, $t29)[1], $l4, $l3);
$l1 = $t30;
} while (false);
$t31 = $l0; $t32 = $l5; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255);
$t33 = $l0 + 4; $t34 = $l1; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
