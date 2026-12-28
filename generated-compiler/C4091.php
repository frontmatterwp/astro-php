<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4091 {
public static function f4091($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
$t0 = $l1 + 553; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = (ord($__astroCompiler_M[$t0])) & 4;
if ($t1) { break 1; }
$t2 = C4059::f4059($l1);
$t3 = $t2;
if ($t3) { break 2; }
C4092::f4092(($l3 + 24) & 0xFFFFFFFF, $l1, $l2);
$t4 = $l3 + 28; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l1 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l3 + 24; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l2 = ord($__astroCompiler_M[$t5]);
break 3;
} while (false);
$t6 = $l1 + 288; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l2 = unpack('V', $__astroCompiler_M, $t6)[1];
C3604::f3604($l1);
$t7 = $l1 + 288; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C4093::f4093(($l3 + 40) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t7)[1]);
$t8 = $l1 + 544; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l1 + 548; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l3 + 40; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = $l3 + 44; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
C4094::f4094(($l3 + 32) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t8)[1], $l2, unpack('V', $__astroCompiler_M, $t9)[1], ord($__astroCompiler_M[$t10]), unpack('V', $__astroCompiler_M, $t11)[1]);
$l2 = 13;
$t12 = $l3 + 36; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l1 = unpack('V', $__astroCompiler_M, $t12)[1];
break 2;
} while (false);
$t13 = $l1 + 288; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$l6 = unpack('P', $__astroCompiler_M, $t13)[1];
$l2 = ($l6 & 0xFFFFFFFF);
do {
do {
$t14 = $l1 + 553; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = (__s32((__s8_32(ord($__astroCompiler_M[$t14])))) < __s32(0));
if ($t15) { break 1; }
$t16 = C4095::f4095($l2, ((__shru64($l6, 32)) & 0xFFFFFFFF));
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t16);
break 2;
} while (false);
$t17 = $l1 + 536; $t18 = 1; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255);
$t19 = C4095::f4095($l2, ((__shru64($l6, 32)) & 0xFFFFFFFF));
C3953::f3953($l1, $t19);
} while (false);
C3604::f3604($l1);
$t20 = $l1 + 553; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = $l1 + 553; $t22 = (ord($__astroCompiler_M[$t20])) | 4; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255);
$t23 = $l1 + 288; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
C4093::f4093(($l3 + 16) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t23)[1]);
$t24 = $l3 + 20; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l4 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l3 + 16; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$l5 = ord($__astroCompiler_M[$t25]);
$t26 = $l1 + 553; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$t27 = $l1 + 553; $t28 = (ord($__astroCompiler_M[$t26])) & 251; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255);
$t29 = $l1 + 544; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l1 + 548; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
C4094::f4094(($l3 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t29)[1], $l2, unpack('V', $__astroCompiler_M, $t30)[1], $l5, $l4);
$l2 = 13;
$t31 = $l3 + 12; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l1 = unpack('V', $__astroCompiler_M, $t31)[1];
} while (false);
$t32 = $l0; $t33 = $l2; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255);
$t34 = $l0 + 4; $t35 = $l1; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
