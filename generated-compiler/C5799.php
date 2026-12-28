<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5799 {
public static function f5799($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = ($__astroCompiler_G0 - 208) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 72; $t2 = unpack('P', $__astroCompiler_M, $t0)[1]; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
__st64($__astroCompiler_M, $t1, $t2);
$t3 = $l2 + 92; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l1 + 116; $t5 = unpack('V', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
do {
do {
$t6 = $l1 + 300; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = ((unpack('V', $__astroCompiler_M, $t6)[1]) !== 1);
if ($t7) { break 1; }
$t8 = $l1 + 316; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l4 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l1 + 312; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l5 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l1 + 308; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l6 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l1 + 304; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l7 = unpack('V', $__astroCompiler_M, $t11)[1];
break 2;
} while (false);
C5716::f5716(($l3 + 24) & 0xFFFFFFFF, $l2);
$t12 = $l1 + 64; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
C5715::f5715(($l3 + 8) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF, unpack('e', $__astroCompiler_M, $t12)[1]);
$t13 = $l3 + 8; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l7 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l3 + 12; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l6 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l3 + 16; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l5 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l3 + 20; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l4 = unpack('V', $__astroCompiler_M, $t16)[1];
} while (false);
$l8 = ($l1 + 204) & 0xFFFFFFFF;
C5727::f5727($l8, $l7);
$l7 = ($l1 + 120) & 0xFFFFFFFF;
C5762::f5762($l7, $l5, $l4, $l6);
C5800::f5800($l1, $l2);
$t17 = $l1 + 56; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$t18 = $l3 + 32; $t19 = unpack('P', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
$t20 = $l1 + 48; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$t21 = $l3 + 24; $t22 = unpack('P', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
__st64($__astroCompiler_M, $t21, $t22);
C5711::f5711(($l3 + 8) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF);
C5801::f5801(($l3 + 24) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
C5271::f5271(($l1 + 200) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF);
$t23 = $l1 + 116; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l4 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l1 + 72; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$l9 = unpack('P', $__astroCompiler_M, $t24)[1];
C5931::f5931($l3, ($l2 + 16) & 0xFFFFFFFF);
$t25 = $l3; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$l10 = unpack('P', $__astroCompiler_M, $t25)[1];
__copy($__astroCompiler_M, ($l3 + 24) & 0xFFFFFFFF, $l8, 36);
__copy($__astroCompiler_M, ((($l3 + 24) & 0xFFFFFFFF) + 36) & 0xFFFFFFFF, $l7, 84);
__copy($__astroCompiler_M, ((($l3 + 24) & 0xFFFFFFFF) + 120) & 0xFFFFFFFF, ($l1 + 248) & 0xFFFFFFFF, 52);
$t26 = $l1 + 4; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$t27 = $l0 + 212; $t28 = unpack('P', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
__st64($__astroCompiler_M, $t27, $t28);
$t29 = $l1 + 12; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l0 + 220; $t31 = unpack('V', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l1 + 100; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l3 + 204; $t34 = unpack('V', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l1 + 92; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$t36 = $l3 + 196; $t37 = unpack('P', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
__copy($__astroCompiler_M, $l0, ($l3 + 24) & 0xFFFFFFFF, 184);
$t38 = $l0 + 204; $t39 = 4; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
__st64($__astroCompiler_M, $t38, $t39);
$t40 = $l0 + 196; $t41 = $l10; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
__st64($__astroCompiler_M, $t40, $t41);
$t42 = $l0 + 188; $t43 = $l9; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
__st64($__astroCompiler_M, $t42, $t43);
$t44 = $l0 + 184; $t45 = $l4; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
C5392::f5392(($l1 + 16) & 0xFFFFFFFF);
C5802::f5802(($l1 + 32) & 0xFFFFFFFF);
C2698::f2698(($l1 + 80) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l3 + 208) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
