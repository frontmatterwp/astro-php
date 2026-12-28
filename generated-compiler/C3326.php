<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3326 {
public static function f3326($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = C3118::f3118($l1);
$l4 = $t0;
do {
do {
do {
do {
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) !== 16);
if ($t2) { break 1; }
$t3 = $l1 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l5 + 28; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l6 = ord($__astroCompiler_M[$t4]);
$t5 = ($l6 < 3);
if ($t5) { break 1; }
$t6 = $l5 + 28; $t7 = 2; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
$t8 = $l5 + 12; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = ((unpack('V', $__astroCompiler_M, $t8)[1]) === 0);
if ($t9) { break 2; }
$t10 = $l5 + 8; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l5 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l5 + 32; $t12 = 2; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255);
$l7 = ($l5 + 8) & 0xFFFFFFFF;
$t13 = C6197::f6197($l7);
$l8 = $t13;
$t14 = ($l8 === 0);
if ($t14) { break 3; }
$t15 = C2561::f2561($l8);
$l9 = $t15;
$t16 = $l8 + 16; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l3 + 40; $t18 = unpack('V', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l8 + 8; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$t20 = $l3 + 32; $t21 = unpack('P', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$t22 = C6197::f6197($l7);
$l8 = $t22;
$t23 = ($l8 === 0);
if ($t23) { break 4; }
C1544::f1544(($l3 + 60) & 0xFFFFFFFF, $l8);
$t24 = $l3 + 64; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = $l3 + 68; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
C1018::f1018(($l3 + 44) & 0xFFFFFFFF, $l2, unpack('V', $__astroCompiler_M, $t24)[1], unpack('V', $__astroCompiler_M, $t25)[1], $l4, 6);
C20::f20(($l3 + 60) & 0xFFFFFFFF);
C1074::f1074(($l3 + 24) & 0xFFFFFFFF, ($l3 + 44) & 0xFFFFFFFF, $l2);
$t26 = $l5 + 12; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l8 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l3 + 28; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = $l5 + 12; $t29 = unpack('V', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l5 + 8; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$l7 = ord($__astroCompiler_M[$t30]);
$t31 = $l5 + 8; $t32 = 0; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255);
$t33 = $l2 + 352; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l5 = unpack('V', $__astroCompiler_M, $t33)[1];
C1075::f1075(($l3 + 16) & 0xFFFFFFFF, ($l3 + 44) & 0xFFFFFFFF, $l2);
$t34 = $l3 + 93; $t35 = 0; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255);
$t36 = $l3 + 92; $t37 = $l6; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255);
$t38 = $l3 + 88; $t39 = 4294967295; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l3 + 80; $t41 = 7; if ($t40 < 0 || $t40 + 1 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255);
$t42 = $l3 + 76; $t43 = 0; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l3 + 72; $t45 = $l8; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l3 + 68; $t47 = $l7; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255);
$t48 = $l3 + 60; $t49 = 0; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
__st64($__astroCompiler_M, $t48, $t49);
$t50 = $l3 + 20; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$t51 = $l3 + 84; $t52 = unpack('V', $__astroCompiler_M, $t50)[1]; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
C1153::f1153(($l3 + 96) & 0xFFFFFFFF, $l5, ($l3 + 60) & 0xFFFFFFFF);
$l8 = ($l1 + 24) & 0xFFFFFFFF;
$t53 = C2509::f2509($l5, 0, 0, $l6, ($l3 + 96) & 0xFFFFFFFF);
$l6 = $t53;
do {
do {
$t54 = $l1 + 24; if ($t54 < 0 || $t54 + 1 > $__astroCompiler_N) __oob($t54);
$l7 = ord($__astroCompiler_M[$t54]);
$t55 = $l7;
if ($t55) { break 1; }
$t56 = $l1 + 28; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$t57 = C2940::f2940(unpack('V', $__astroCompiler_M, $t56)[1]);
$l5 = $t57;
break 2;
} while (false);
$t58 = C3118::f3118($l1);
$t59 = C3441::f3441(($l2 + 224) & 0xFFFFFFFF, $l8, $t58, 0);
$l5 = $t59;
} while (false);
$l10 = ($l2 + 224) & 0xFFFFFFFF;
C2889::f2889($l10, $l9, $l5);
C5777::f5777($l10, $l4, $l5, ($l3 + 32) & 0xFFFFFFFF);
do {
$t60 = $l7;
if ($t60) { break 1; }
$t61 = $l1 + 28; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
C2730::f2730(((unpack('V', $__astroCompiler_M, $t61)[1]) + 8) & 0xFFFFFFFF, 0, 32, $l6);
break 2;
} while (false);
$t62 = $l2 + 352; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
C2624::f2624(($l3 + 8) & 0xFFFFFFFF, $l8, unpack('V', $__astroCompiler_M, $t62)[1]);
$t63 = $l3 + 8; if ($t63 < 0 || $t63 + 1 > $__astroCompiler_N) __oob($t63);
$l4 = ord($__astroCompiler_M[$t63]);
$t64 = $l2 + 352; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l8 = unpack('V', $__astroCompiler_M, $t64)[1];
$t65 = $l3 + 12; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$t66 = $l3 + 72; $t67 = unpack('V', $__astroCompiler_M, $t65)[1]; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l3 + 68; $t69 = $l4; if ($t68 < 0 || $t68 + 1 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255);
$t70 = $l3 + 64; $t71 = $l6; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l3 + 60; $t73 = 32; if ($t72 < 0 || $t72 + 1 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255);
C1141::f1141(($l3 + 96) & 0xFFFFFFFF, $l8, ($l3 + 60) & 0xFFFFFFFF);
$t74 = $l2 + 352; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
C2788::f2788($l3, unpack('V', $__astroCompiler_M, $t74)[1], 0, 0, ($l3 + 96) & 0xFFFFFFFF, $l5);
$t75 = $l3 + 4; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$t76 = $l1 + 28; $t77 = unpack('V', $__astroCompiler_M, $t75)[1]; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l1 + 24; $t79 = 0; if ($t78 < 0 || $t78 + 1 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 112) & 0xFFFFFFFF;
return;
} while (false);
C11809::f11809(1111512);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1111528);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1111544);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
