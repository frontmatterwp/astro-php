<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10502 {
public static function f10502($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C9028::f9028($l1);
C7511::f7511(($l2 + 24) & 0xFFFFFFFF, $l1);
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = (unpack('V', $__astroCompiler_M, $t0)[1]) + 20; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l2 + 28; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l2 + 24; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
C11460::f11460(($l2 + 76) & 0xFFFFFFFF, $l1);
$t4 = $l2 + 80; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l6 = unpack('V', $__astroCompiler_M, $t4)[1];
do {
do {
$t5 = $l2 + 76; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l7 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = ($l7 === 4294967295);
if ($t6) { break 1; }
$t7 = $l2 + 92; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$t8 = $l0 + 20; $t9 = unpack('P', $__astroCompiler_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$t10 = $l2 + 84; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = $l0 + 12; $t12 = unpack('P', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$t13 = $l2 + 100; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l0 + 28; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l0 + 8; $t17 = $l6; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0 + 4; $t19 = $l7; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l0; $t21 = 4294967295; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
$t22 = $l6; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l7 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = (((($l7 > 1)) ? (($l7 + 4294967294) & 0xFFFFFFFF) : 9) + 4294967274) & 0xFFFFFFFF;
if ($t23 === 0) { break 3; } elseif ($t23 === 1) { break 2; } else { break 1; }
} while (false);
C7582::f7582(($l0 + 4) & 0xFFFFFFFF, $l6);
$t24 = $l0 + 32; $t25 = $l4; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l0 + 28; $t27 = $l5; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l0; $t29 = 4294967295; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
break 6;
} while (false);
$t30 = $l1 + 5; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$l7 = ord($__astroCompiler_M[$t30]);
$t31 = $l1; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l6 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = $l6 + 28; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l4 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l6 + 24; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l5 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l6 + 20; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l6 = unpack('V', $__astroCompiler_M, $t34)[1];
C9802::f9802(($l2 + 76) & 0xFFFFFFFF, $l1);
do {
$t35 = $l2 + 76; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = ((unpack('V', $__astroCompiler_M, $t35)[1]) === 4294967294);
if ($t36) { break 1; }
$t37 = $l1 + 5; $t38 = $l7; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255);
$t39 = $l1; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l7 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = $l7 + 28; $t41 = $l4; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l7 + 24; $t43 = $l5; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l7 + 20; $t45 = $l6; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 40) & 0xFFFFFFFF, ($l2 + 76) & 0xFFFFFFFF, 36);
$t46 = $l2 + 40; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = ((unpack('V', $__astroCompiler_M, $t46)[1]) === 4294967294);
if ($t47) { break 4; }
C9464::f9464(($l2 + 40) & 0xFFFFFFFF);
break 2;
} while (false);
C244::f244(($l2 + 16) & 0xFFFFFFFF, ($l6 + 4) & 0xFFFFFFFF);
$t48 = $l2 + 16; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = $l2 + 20; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
C7513::f7513(($l2 + 8) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF, 8, unpack('V', $__astroCompiler_M, $t48)[1], unpack('V', $__astroCompiler_M, $t49)[1]);
$t50 = $l2 + 8; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l6 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = $l2 + 12; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$t52 = C716::f716(($l6) ? $l6 : 1198568, ($l6) ? (unpack('V', $__astroCompiler_M, $t51)[1]) : 1, 1213825, 8);
$t53 = ($t52 === 0);
if ($t53) { break 1; }
$t54 = $l1 + 5; if ($t54 < 0 || $t54 + 1 > $__astroCompiler_N) __oob($t54);
$l7 = ord($__astroCompiler_M[$t54]);
$t55 = $l1; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l6 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = $l6 + 28; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l4 = unpack('V', $__astroCompiler_M, $t56)[1];
$t57 = $l6 + 24; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l5 = unpack('V', $__astroCompiler_M, $t57)[1];
$t58 = $l6 + 20; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l6 = unpack('V', $__astroCompiler_M, $t58)[1];
C9804::f9804(($l2 + 76) & 0xFFFFFFFF, $l1);
do {
$t59 = $l2 + 76; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$t60 = ((unpack('V', $__astroCompiler_M, $t59)[1]) === 4294967294);
if ($t60) { break 1; }
$t61 = $l1 + 5; $t62 = $l7; if ($t61 < 0 || $t61 + 1 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255);
$t63 = $l1; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l7 = unpack('V', $__astroCompiler_M, $t63)[1];
$t64 = $l7 + 28; $t65 = $l4; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l7 + 24; $t67 = $l5; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l7 + 20; $t69 = $l6; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 40) & 0xFFFFFFFF, ($l2 + 76) & 0xFFFFFFFF, 36);
$t70 = $l2 + 40; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$t71 = ((unpack('V', $__astroCompiler_M, $t70)[1]) === 4294967294);
if ($t71) { break 2; }
C9464::f9464(($l2 + 40) & 0xFFFFFFFF);
} while (false);
C9806::f9806(($l2 + 76) & 0xFFFFFFFF, $l1);
do {
$t72 = $l2 + 76; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l6 = unpack('V', $__astroCompiler_M, $t72)[1];
$t73 = ($l6 === 4294967294);
if ($t73) { break 1; }
$t74 = $l2 + 104; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
$t75 = $l0 + 28; $t76 = unpack('P', $__astroCompiler_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
__st64($__astroCompiler_M, $t75, $t76);
$t77 = $l2 + 96; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
$t78 = $l0 + 20; $t79 = unpack('P', $__astroCompiler_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
__st64($__astroCompiler_M, $t78, $t79);
$t80 = $l2 + 88; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
$t81 = $l0 + 12; $t82 = unpack('P', $__astroCompiler_M, $t80)[1]; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
__st64($__astroCompiler_M, $t81, $t82);
$t83 = $l2 + 80; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
$t84 = $l0 + 4; $t85 = unpack('P', $__astroCompiler_M, $t83)[1]; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
__st64($__astroCompiler_M, $t84, $t85);
$t86 = $l0; $t87 = $l6; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255); $__astroCompiler_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroCompiler_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroCompiler_M[$t86 + 3] = chr(($t87 >> 24) & 255);
break 4;
} while (false);
$t88 = $l1; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$l1 = unpack('V', $__astroCompiler_M, $t88)[1];
$t89 = $l1 + 12; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$t90 = $l1 + 20; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
C8966::f8966($l2, ((unpack('V', $__astroCompiler_M, $t89)[1]) + $l3) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t90)[1]) - $l3) & 0xFFFFFFFF);
$t91 = $l2; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
$t92 = $l0 + 8; $t93 = unpack('P', $__astroCompiler_M, $t91)[1]; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
__st64($__astroCompiler_M, $t92, $t93);
$t94 = $l0; $t95 = 1537598291966; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
__st64($__astroCompiler_M, $t94, $t95);
break 3;
} while (false);
__copy($__astroCompiler_M, $l0, ($l2 + 40) & 0xFFFFFFFF, 36);
break 2;
} while (false);
__copy($__astroCompiler_M, $l0, ($l2 + 40) & 0xFFFFFFFF, 36);
} while (false);
$__astroCompiler_G0 = ($l2 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
