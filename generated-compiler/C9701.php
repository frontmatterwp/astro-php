<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9701 {
public static function f9701($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 176) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l4 = 1;
$t0 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l2 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = ((((unpack('V', $__astroCompiler_M, $t0)[1]) - (unpack('V', $__astroCompiler_M, $t1)[1])) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l6 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l0 + 24; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = (unpack('V', $__astroCompiler_M, $t3)[1]) + 48; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l7 = unpack('V', $__astroCompiler_M, $t4)[1];
do {
do {
do {
do {
do {
do {
do {
do {
$t5 = $l1; if ($t5 < 0 || $t5 + 2 > $__astroCompiler_N) __oob($t5);
$l2 = __s16_32(ord($__astroCompiler_M[$t5]) | (ord($__astroCompiler_M[$t5 + 1]) << 8));
$l8 = ($l2 + 4294966935) & 0xFFFFFFFF;
$l9 = (((__s32($l2) > __s32(360))) ? $l8 : 18) & 65535;
$t6 = ($l9 + 4294967274) & 0xFFFFFFFF;
if ($t6 === 0) { break 4; } elseif ($t6 === 1) { break 2; } else { break 1; }
} while (false);
$t7 = ($l9 !== 15);
if ($t7) { break 5; }
$t8 = $l1 + 12; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l3 + 8; $t10 = unpack('V', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l1 + 4; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l3; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
do {
$t14 = $l0 + 36; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = ord($__astroCompiler_M[$t14]);
if ($t15) { break 1; }
$t16 = $l3 + 8; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = unpack('V', $__astroCompiler_M, $t16)[1];
if ($t17) { break 3; }
} while (false);
C9500::f9500($l3);
$t18 = $l1; if ($t18 < 0 || $t18 + 2 > $__astroCompiler_N) __oob($t18);
$l2 = (ord($__astroCompiler_M[$t18]) | (ord($__astroCompiler_M[$t18 + 1]) << 8));
$l8 = ($l2 + 4294966935) & 0xFFFFFFFF;
} while (false);
$l4 = 1;
$l2 = (((__s32((__s16_32($l2 & 65535))) > __s32(360))) ? $l8 : 18) & 65535;
$t19 = ($l2 > 23);
if ($t19) { break 5; }
$t20 = ((1 << ($l2 & 31)) & 0xFFFFFFFF) & 12615680;
if ($t20) { break 6; }
break 5;
} while (false);
$t21 = $l0 + 32; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l2 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l3 + 40; $t23 = $l5; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l3 + 36; $t25 = $l6; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l3 + 32; $t27 = $l7; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l3 + 16; $t29 = 2147483664; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$l4 = ($l1 + 4) & 0xFFFFFFFF;
$t30 = $l4 + 8; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = $l3 + 28; $t32 = unpack('V', $__astroCompiler_M, $t30)[1]; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l4; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
$t34 = $l3 + 20; $t35 = unpack('P', $__astroCompiler_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
__st64($__astroCompiler_M, $t34, $t35);
C9705::f9705($l2, ($l3 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
$t36 = $l1 + 16; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
$l10 = unpack('P', $__astroCompiler_M, $t36)[1];
$t37 = $l3 + 60; $t38 = $l5; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l3 + 56; $t40 = $l6; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l3 + 52; $t42 = $l7; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l3 + 44; $t44 = $l10; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
__st64($__astroCompiler_M, $t43, $t44);
$t45 = $l3 + 32; $t46 = 4294967295; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l3 + 16; $t48 = 2147483673; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l1 + 12; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$t50 = $l3 + 28; $t51 = unpack('V', $__astroCompiler_M, $t49)[1]; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l1 + 4; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
$t53 = $l3 + 20; $t54 = unpack('P', $__astroCompiler_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
__st64($__astroCompiler_M, $t53, $t54);
$t55 = $l0 + 32; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
C9705::f9705(unpack('V', $__astroCompiler_M, $t55)[1], ($l3 + 16) & 0xFFFFFFFF);
} while (false);
$l4 = 0;
} while (false);
$t56 = $l1; if ($t56 < 0 || $t56 + 2 > $__astroCompiler_N) __oob($t56);
$l2 = __s16_32(ord($__astroCompiler_M[$t56]) | (ord($__astroCompiler_M[$t56 + 1]) << 8));
$l2 = (((__s32($l2) > __s32(360))) ? (($l2 + 4294966935) & 0xFFFFFFFF) : 18) & 65535;
$t57 = ($l2 > 23);
if ($t57) { break 1; }
$t58 = ((1 << ($l2 & 31)) & 0xFFFFFFFF) & 12615680;
if ($t58) { break 2; }
} while (false);
C9496::f9496($l1);
} while (false);
$__astroCompiler_G0 = ($l3 + 176) & 0xFFFFFFFF;
return $l4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
