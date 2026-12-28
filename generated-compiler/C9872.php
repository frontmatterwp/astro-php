<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9872 {
public static function f9872($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C7511::f7511(($l2 + 24) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 28; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2 + 24; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
C10468::f10468(($l2 + 32) & 0xFFFFFFFF, $l1);
$t2 = $l2 + 36; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
do {
do {
$t3 = $l2 + 32; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l5 === 4294967295);
if ($t4) { break 1; }
$t5 = $l2 + 48; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = $l0 + 20; $t7 = unpack('P', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l2 + 40; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 12; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l2 + 56; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 28; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l0 + 8; $t15 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0 + 4; $t17 = $l5; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0; $t19 = 4294967295; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
break 2;
} while (false);
C244::f244(($l2 + 16) & 0xFFFFFFFF, $l1);
$t20 = $l2 + 16; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l2 + 20; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
C7513::f7513(($l2 + 8) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF, 10, unpack('V', $__astroCompiler_M, $t20)[1], unpack('V', $__astroCompiler_M, $t21)[1]);
$l6 = 0;
do {
do {
$t22 = $l2 + 8; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l5 = unpack('V', $__astroCompiler_M, $t22)[1];
$l7 = ($l5) ? $l5 : 1198568;
$t23 = $l2 + 12; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l5 = ($l5) ? (unpack('V', $__astroCompiler_M, $t23)[1]) : 1;
$t24 = C716::f716($l7, $l5, 1206328, 5);
$t25 = $t24;
if ($t25) { break 1; }
do {
$t26 = C716::f716($l7, $l5, 1206333, 3);
$t27 = ($t26 === 0);
if ($t27) { break 1; }
$l6 = 1;
break 2;
} while (false);
$t28 = C716::f716($l7, $l5, 1216750, 10);
$t29 = $t28;
if ($t29) { break 1; }
$l6 = 1;
$t30 = C716::f716($l7, $l5, 1216760, 8);
$t31 = $t30;
if ($t31) { break 1; }
do {
$t32 = C716::f716($l7, $l5, 1209738, 9);
$t33 = ($t32 === 0);
if ($t33) { break 1; }
$l6 = 2;
break 2;
} while (false);
$t34 = C716::f716($l7, $l5, 1209747, 9);
$t35 = ($t34 === 0);
if ($t35) { break 2; }
$l6 = 3;
} while (false);
$t36 = $l0; $t37 = 4294967294; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l0 + 4; $t39 = $l6; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255);
break 2;
} while (false);
C7514::f7514($l2, $l1);
$t40 = $l2; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$l8 = unpack('P', $__astroCompiler_M, $t40)[1];
$t41 = $l0 + 32; $t42 = $l3; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l0 + 28; $t44 = $l4; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l0 + 8; $t46 = $l8; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
__st64($__astroCompiler_M, $t45, $t46);
$t47 = $l0; $t48 = 12884901887; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
__st64($__astroCompiler_M, $t47, $t48);
} while (false);
$__astroCompiler_G0 = ($l2 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
