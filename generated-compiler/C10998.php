<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10998 {
public static function f10998($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l3 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$l5 = ((__s32($l4) > __s32(15))) ? $l4 : 15;
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l6 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l5 !== (((__s32($l6) > __s32(15))) ? $l6 : 15));
if ($t2) { break 3; }
do {
do {
do {
$t3 = ($l5 + 4294967281) & 0xFFFFFFFF;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 2; } elseif ($t3 === 2) { break 3; } elseif ($t3 === 3) { break 5; } else { break 1; }
} while (false);
$l4 = ((__s32($l4) > __s32(12))) ? (($l4 + 4294967283) & 0xFFFFFFFF) : 3;
$t4 = ($l4 !== (((__s32($l6) > __s32(12))) ? (($l6 + 4294967283) & 0xFFFFFFFF) : 3));
if ($t4) { break 5; }
do {
do {
do {
do {
$t5 = $l4;
if ($t5 === 0) { break 4; } elseif ($t5 === 1) { break 1; } elseif ($t5 === 2) { break 2; } elseif ($t5 === 3) { break 3; } else { break 4; }
} while (false);
$t6 = $l2 + 24; $t7 = ($l0 + 4) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2 + 28; $t9 = ($l1 + 4) & 0xFFFFFFFF; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = C10999::f10999(($l2 + 24) & 0xFFFFFFFF, ($l2 + 28) & 0xFFFFFFFF);
$l3 = $t10;
break 8;
} while (false);
$t11 = $l2 + 16; $t12 = ($l0 + 48) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l2 + 20; $t14 = ($l0 + 4) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l2 + 24; $t16 = ($l1 + 48) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l2 + 28; $t18 = ($l1 + 4) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$l3 = 0;
$t19 = C10999::f10999(($l2 + 16) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
$t20 = ($t19 === 0);
if ($t20) { break 7; }
$t21 = $l0 + 60; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$t22 = $l1 + 60; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = ((ord($__astroCompiler_M[$t21])) !== (ord($__astroCompiler_M[$t22])));
if ($t23) { break 7; }
$t24 = C11000::f11000(($l2 + 20) & 0xFFFFFFFF, ($l2 + 28) & 0xFFFFFFFF);
$l3 = $t24;
break 7;
} while (false);
$t25 = $l2 + 8; $t26 = ($l0 + 88) & 0xFFFFFFFF; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l2 + 12; $t28 = $l0; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l2 + 16; $t30 = ($l0 + 44) & 0xFFFFFFFF; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l2 + 20; $t32 = ($l1 + 88) & 0xFFFFFFFF; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l2 + 24; $t34 = $l1; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l2 + 28; $t36 = ($l1 + 44) & 0xFFFFFFFF; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$l3 = 0;
$t37 = C10999::f10999(($l2 + 8) & 0xFFFFFFFF, ($l2 + 20) & 0xFFFFFFFF);
$t38 = ($t37 === 0);
if ($t38) { break 6; }
$t39 = C11000::f11000(($l2 + 12) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
$t40 = ($t39 === 0);
if ($t40) { break 6; }
$t41 = $l0 + 100; if ($t41 < 0 || $t41 + 1 > $__astroCompiler_N) __oob($t41);
$t42 = $l1 + 100; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$t43 = ((ord($__astroCompiler_M[$t41])) !== (ord($__astroCompiler_M[$t42])));
if ($t43) { break 6; }
$t44 = C11000::f11000(($l2 + 16) & 0xFFFFFFFF, ($l2 + 28) & 0xFFFFFFFF);
$t45 = ($t44 === 0);
if ($t45) { break 6; }
$t46 = $l0 + 101; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$t47 = $l1 + 101; if ($t47 < 0 || $t47 + 1 > $__astroCompiler_N) __oob($t47);
$l3 = (int)(((ord($__astroCompiler_M[$t46])) === (ord($__astroCompiler_M[$t47]))));
break 6;
} while (false);
$t48 = $l2 + 16; $t49 = ($l0 + 48) & 0xFFFFFFFF; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l2 + 20; $t51 = ($l0 + 4) & 0xFFFFFFFF; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l2 + 24; $t53 = ($l1 + 48) & 0xFFFFFFFF; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l2 + 28; $t55 = ($l1 + 4) & 0xFFFFFFFF; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$l3 = 0;
$t56 = C10999::f10999(($l2 + 16) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
$t57 = ($t56 === 0);
if ($t57) { break 5; }
$t58 = C11000::f11000(($l2 + 20) & 0xFFFFFFFF, ($l2 + 28) & 0xFFFFFFFF);
$l3 = $t58;
break 5;
} while (false);
$t59 = $l1 + 4; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l1 = unpack('V', $__astroCompiler_M, $t59)[1];
$t60 = $l0 + 4; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l0 = unpack('V', $__astroCompiler_M, $t60)[1];
continue 2;
} while (false);
break;
}
$t61 = $l0 + 16; if ($t61 < 0 || $t61 + 1 > $__astroCompiler_N) __oob($t61);
$t62 = $l1 + 16; if ($t62 < 0 || $t62 + 1 > $__astroCompiler_N) __oob($t62);
$t63 = ((ord($__astroCompiler_M[$t61])) !== (ord($__astroCompiler_M[$t62])));
if ($t63) { break 2; }
$t64 = $l0 + 12; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l4 = unpack('V', $__astroCompiler_M, $t64)[1];
$t65 = $l1 + 12; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$t66 = ($l4 !== (unpack('V', $__astroCompiler_M, $t65)[1]));
if ($t66) { break 2; }
$t67 = $l0 + 8; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$t68 = $l1 + 8; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$t69 = C11001::f11001(unpack('V', $__astroCompiler_M, $t67)[1], unpack('V', $__astroCompiler_M, $t68)[1], $l4);
$l3 = $t69;
break 2;
} while (false);
$t70 = C10951::f10951(($l0 + 4) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$l3 = $t70;
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
