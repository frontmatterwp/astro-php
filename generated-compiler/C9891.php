<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9891 {
public static function f9891($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C9230::f9230(($l2 + 32) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 36; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
$t1 = $l2 + 32; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l3 === 4294967295);
if ($t2) { break 1; }
$t3 = $l2 + 48; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$t4 = $l0 + 20; $t5 = unpack('P', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$t6 = $l2 + 40; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$t7 = $l0 + 12; $t8 = unpack('P', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$t9 = $l2 + 56; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$t10 = $l0 + 28; $t11 = unpack('P', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l0 + 8; $t13 = $l1; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0 + 4; $t15 = $l3; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0; $t17 = 4294967295; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
break 2;
} while (false);
C244::f244(($l2 + 24) & 0xFFFFFFFF, $l1);
$t18 = $l2 + 24; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l2 + 28; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
C7513::f7513(($l2 + 16) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF, 17, unpack('V', $__astroCompiler_M, $t18)[1], unpack('V', $__astroCompiler_M, $t19)[1]);
$l4 = 1;
$l5 = 4;
do {
do {
$t20 = $l2 + 16; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l3 = unpack('V', $__astroCompiler_M, $t20)[1];
$l6 = ($l3) ? $l3 : 1198568;
$t21 = $l2 + 20; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l3 = ($l3) ? (unpack('V', $__astroCompiler_M, $t21)[1]) : 1;
$t22 = C716::f716($l6, $l3, 1216678, 4);
$t23 = ($t22 === 0);
if ($t23) { break 1; }
$l4 = 0;
break 2;
} while (false);
$t24 = C716::f716($l6, $l3, 1216682, 5);
$t25 = $t24;
if ($t25) { break 1; }
do {
$t26 = C716::f716($l6, $l3, 1216687, 8);
$t27 = ($t26 === 0);
if ($t27) { break 1; }
$l4 = 2;
break 2;
} while (false);
do {
$t28 = C716::f716($l6, $l3, 1216695, 8);
$t29 = ($t28 === 0);
if ($t29) { break 1; }
$l4 = 3;
break 2;
} while (false);
$l5 = 4;
do {
$t30 = C716::f716($l6, $l3, 1216703, 17);
$t31 = ($t30 === 0);
if ($t31) { break 1; }
$l4 = 4;
break 2;
} while (false);
do {
$t32 = C716::f716($l6, $l3, 1216720, 10);
$t33 = ($t32 === 0);
if ($t33) { break 1; }
$l4 = 5;
break 2;
} while (false);
do {
$t34 = C716::f716($l6, $l3, 1216730, 3);
$t35 = ($t34 === 0);
if ($t35) { break 1; }
$l4 = 6;
break 2;
} while (false);
C9199::f9199(($l2 + 8) & 0xFFFFFFFF, $l1);
$t36 = $l2 + 12; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l4 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = $l2 + 8; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = $l0 + 8; $t39 = unpack('V', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l0 + 4; $t41 = 7; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$l5 = 12;
} while (false);
$t42 = $l0; $t43 = 4294967294; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = (($l0 + $l5) & 0xFFFFFFFF); $t45 = $l4; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
