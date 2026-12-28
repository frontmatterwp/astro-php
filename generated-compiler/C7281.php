<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7281 {
public static function f7281($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__astroCompiler_G0 - 2064) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$l5 = ($l4 + 48) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l6 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
$t1 = $l2;
if ($t1) { break 1; }
$t2 = ($l3 === 0);
if ($t2) { break 3; }
$t3 = ($l6 === 0);
if ($t3) { break 3; }
} while (false);
do {
do {
do {
do {
$t4 = ($l6 >= 1004);
if ($t4) { break 1; }
do {
do {
do {
$t5 = ($l2 < 1004);
if ($t5) { break 1; }
$t6 = ($l6 === 0);
if ($t6) { break 2; }
} while (false);
do {
$t7 = ((($l6 + $l2) & 0xFFFFFFFF) > 1003);
if ($t7) { break 1; }
do {
$t8 = $l3;
if ($t8) { break 1; }
C3499::f3499($l0, $l1, $l2);
break 8;
} while (false);
do {
$t9 = ($l6 === 0);
if ($t9) { break 1; }
C3499::f3499($l0, $l1, $l2);
$l1 = 1;
$l2 = 0;
break 7;
} while (false);
$t10 = ($l2 === 0);
if ($t10) { break 7; }
$l7 = 1;
$l6 = 0;
$l8 = $l2;
$l9 = $l1;
break 3;
} while (false);
$t11 = C7283::f7283((1004 - $l6) & 0xFFFFFFFF, $l1, $l2);
$l6 = $t11;
$t12 = ($l6 !== $l2);
if ($t12) { break 4; }
$l6 = ($l2 + 4294967295) & 0xFFFFFFFF;
do {
$t13 = ($l2 === 0);
if ($t13) { break 1; }
$t14 = (($l1 + $l6) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$l6 = ($l2 - ((int)(((ord($__astroCompiler_M[$t14])) === 13)))) & 0xFFFFFFFF;
break 5;
} while (false);
C11779::f11779($l6, 0, 1196452);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t15 = C7283::f7283((($l6 < 1004)) ? $l6 : 1004, $l1, $l2);
$l6 = $t15;
C7135::f7135(($l4 + 16) & 0xFFFFFFFF, $l1, $l2, $l6, 1196500);
$t16 = $l4 + 20; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l8 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l4 + 16; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l9 = unpack('V', $__astroCompiler_M, $t17)[1];
C1123::f1123(($l4 + 8) & 0xFFFFFFFF, $l1, $l2, $l6, 1196516);
$t18 = $l4 + 12; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l6 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l4 + 8; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l7 = unpack('V', $__astroCompiler_M, $t19)[1];
} while (false);
$t20 = $l0 + 32; $t21 = $l6; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
C7278::f7278(($l4 + 1056) & 0xFFFFFFFF, $l9, $l8);
__copy($__astroCompiler_M, $l5, ($l4 + 1056) & 0xFFFFFFFF, 1008);
$t22 = $l4 + 40; $t23 = 0; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255);
$t24 = C7255::f7255(($l4 + 40) & 0xFFFFFFFF);
C7279::f7279($l0, $t24);
$l2 = $l6;
$l1 = $l7;
continue 5;
} while (false);
C11527::f11527(1196348, 85, 1196436);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7135::f7135(($l4 + 32) & 0xFFFFFFFF, $l1, $l2, $l6, 1196468);
$t25 = $l4 + 32; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l4 + 36; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
C3499::f3499($l0, unpack('V', $__astroCompiler_M, $t25)[1], unpack('V', $__astroCompiler_M, $t26)[1]);
C1123::f1123(($l4 + 24) & 0xFFFFFFFF, $l1, $l2, $l6, 1196484);
$t27 = $l4 + 28; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l2 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l4 + 24; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l1 = unpack('V', $__astroCompiler_M, $t28)[1];
} while (false);
$t29 = $l0 + 32; $t30 = $l2; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l0 + 4; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = $l0 + 8; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
C7278::f7278($l5, unpack('V', $__astroCompiler_M, $t31)[1], unpack('V', $__astroCompiler_M, $t32)[1]);
$t33 = $l4 + 40; $t34 = 0; if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255);
$t35 = C7255::f7255(($l4 + 40) & 0xFFFFFFFF);
C7279::f7279($l0, $t35);
$t36 = $l0 + 8; $t37 = 0; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
continue 2;
} while (false);
break;
}
$t38 = $l0 + 32; $t39 = 0; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l4 + 2064) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
