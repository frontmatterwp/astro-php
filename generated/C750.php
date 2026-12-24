<?php
namespace AstroPHP\Internal\Generated;
final class C750 {
public static function f750($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l2 = ($__astroPHP_G0 - 224) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l2 + 24; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2 + 16; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l3 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l2 + 28; $t6 = $l3; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2 + 44; $t8 = $l3; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2 + 40; $t10 = 0; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 32; $t12 = 4; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
do {
do {
$t13 = $l1 + 553; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$l4 = __s8_32(ord($__astroPHP_M[$t13]));
$t14 = (__s32($l4) <= __s32(4294967295));
if ($t14) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l3 = 0;
$t15 = $l1 + 540; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = C1748::f1748(unpack('V', $__astroPHP_M, $t15)[1]);
$t17 = ($t16 === 0);
if ($t17) { break 1; }
$t18 = $l1 + 553; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l3 = (int)((((ord($__astroPHP_M[$t18])) & 4) === 0));
} while (false);
$l5 = $l3;
do {
do {
$t19 = $l1 + 296; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$l33 = unpack('P', $__astroPHP_M, $t19)[1];
$l3 = ($l33 & 0xFFFFFFFF);
$t20 = (($l3 & 255) < 2);
if ($t20) { break 1; }
$t21 = $l1 + 312; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = unpack('V', $__astroPHP_M, $t21)[1];
if ($t22) { break 1; }
$l6 = ($l1 + 224) & 0xFFFFFFFF;
$l7 = ($l2 + 144) & 0xFFFFFFFF;
$l8 = ($l2 + 112) & 0xFFFFFFFF;
$l9 = ($l2 + 64) & 0xFFFFFFFF;
$l10 = (int)((__s32($l4) < __s32(0)));
$l3 = $l3;
$t23 = $l1 + 288; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$l34 = unpack('P', $__astroPHP_M, $t23)[1];
$l35 = $l33;
$l4 = $l5;
$l5 = 1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l11 = $l11;
$l12 = $l12;
$l13 = $l13;
$l14 = $l14;
$l15 = $l15;
$l36 = $l36;
$l37 = $l37;
$l16 = $l16;
$l17 = $l17;
$l18 = $l19;
$l33 = $l33;
$l38 = $l38;
$l20 = $l21;
$l22 = $l5;
$l4 = $l4;
$l35 = $l35;
$l34 = $l34;
$l3 = $l3;
do {
$t24 = $l10;
if ($t24) { break 1; }
$t25 = (($l3 & 255) === 132);
if ($t25) { break 3; }
} while (false);
do {
do {
$t26 = (($l4 & 1) === 0);
if ($t26) { break 1; }
do {
$t27 = $l1 + 536; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$t28 = ((ord($__astroPHP_M[$t27])) !== 1);
if ($t28) { break 1; }
$t29 = $l1 + 553; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$t30 = $l1 + 553; $t31 = (ord($__astroPHP_M[$t29])) | 4; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255);
break 2;
} while (false);
$t32 = $l1 + 284; $t33 = 0; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255);
$t34 = $l1 + 312; $t35 = 0; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l1 + 160; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l13 = unpack('V', $__astroPHP_M, $t36)[1];
$l3 = $l13;
$t37 = $l1 + 56; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l4 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = $l1 + 36; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l5 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = $l1 + 206; if ($t39 < 0 || $t39 + 1 > $__astroPHP_N) __oob($t39);
$l21 = ord($__astroPHP_M[$t39]);
$t40 = $l1 + 207; if ($t40 < 0 || $t40 + 1 > $__astroPHP_N) __oob($t40);
$l19 = ord($__astroPHP_M[$t40]);
$l37 = $l34;
$l36 = $l35;
$t41 = $l1 + 316; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l15 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = $l1 + 548; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l16 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = $l1 + 328; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l17 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = $l1 + 64; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
$l38 = unpack('P', $__astroPHP_M, $t44)[1];
$t45 = $l1 + 72; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
$l33 = unpack('P', $__astroPHP_M, $t45)[1];
$t46 = $l2 + 36; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l14 = unpack('V', $__astroPHP_M, $t46)[1];
$l23 = ($l13) ? 2147483649 : 2147483648;
$l13 = 1;
break 2;
} while (false);
$l3 = $l11;
$l4 = $l12;
$l5 = $l13;
$l21 = $l14;
$l19 = $l15;
$l37 = $l37;
$l36 = $l36;
$l15 = $l16;
$l16 = $l17;
$l17 = $l18;
$l38 = $l38;
$l33 = $l33;
$l14 = $l20;
$l23 = 4294967295;
$l13 = 0;
} while (false);
$l24 = $l13;
$l20 = $l14;
$l33 = $l33;
$l38 = $l38;
$l17 = $l17;
$l16 = $l16;
$l15 = $l15;
$l36 = $l36;
$l37 = $l37;
$l14 = $l19;
$l13 = $l21;
$l12 = $l5;
$l11 = $l4;
$l18 = $l3;
C152::f152(($l2 + 8) & 0xFFFFFFFF, $l1, 0);
$t47 = $l2 + 12; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l21 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = $l2 + 8; if ($t48 < 0 || $t48 + 1 > $__astroPHP_N) __oob($t48);
$l19 = ord($__astroPHP_M[$t48]);
do {
$l3 = $l23;
$t49 = ($l3 === 4294967295);
if ($t49) { break 1; }
$t50 = $l2 + 96; $t51 = $l37; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
__st64($__astroPHP_M, $t50, $t51);
$t52 = $l2 + 48; $t53 = $l38; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
$t54 = $l2 + 124; $t55 = $l17; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l2 + 120; $t57 = $l16; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l2 + 116; $t59 = $l15; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l2 + 112; $t61 = 0; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l2 + 85; $t63 = $l14; if ($t62 < 0 || $t62 + 1 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255);
$t64 = $l2 + 84; $t65 = $l13; if ($t64 < 0 || $t64 + 1 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255);
$t66 = $l2 + 80; $t67 = $l12; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l2 + 76; $t69 = $l11; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l2 + 68; $t71 = $l18; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l2 + 64; $t73 = $l3; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l2 + 104; $t75 = $l36; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
__st64($__astroPHP_M, $t74, $t75);
$t76 = $l2 + 56; $t77 = $l33; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
__st64($__astroPHP_M, $t76, $t77);
do {
$t78 = $l1 + 284; if ($t78 < 0 || $t78 + 1 > $__astroPHP_N) __oob($t78);
$t79 = ord($__astroPHP_M[$t78]);
if ($t79) { break 1; }
do {
$t80 = ($l3 < 2147483650);
if ($t80) { break 1; }
do {
$t81 = $l2 + 72; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l4 = unpack('V', $__astroPHP_M, $t81)[1];
$t82 = ($l4 === 0);
if ($t82) { break 1; }
$t83 = $l2 + 68; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l3 = unpack('V', $__astroPHP_M, $t83)[1];
$l4 = $l4;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C208::f208($l3);
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$l5 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l4 = $l5;
$t84 = $l5;
if ($t84) { continue 1; }
break;
}
} while (false);
C112::f112($l9, 4, 4);
} while (false);
$t85 = $l2 + 112; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$t86 = ((unpack('V', $__astroPHP_M, $t85)[1]) === 0);
if ($t86) { break 2; }
C208::f208($l8);
break 2;
} while (false);
__copy($__astroPHP_M, $l7, ($l2 + 48) & 0xFFFFFFFF, 80);
do {
$t87 = $l1 + 232; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$l3 = unpack('V', $__astroPHP_M, $t87)[1];
$t88 = $l1 + 224; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$t89 = ($l3 !== (unpack('V', $__astroPHP_M, $t88)[1]));
if ($t89) { break 1; }
C751::f751($l6);
} while (false);
$t90 = $l1 + 228; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$l4 = ((unpack('V', $__astroPHP_M, $t90)[1]) + (__mul32($l3, 96))) & 0xFFFFFFFF;
$t91 = $l4; $t92 = $l20; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
__copy($__astroPHP_M, ($l4 + 4) & 0xFFFFFFFF, ($l2 + 132) & 0xFFFFFFFF, 92);
$t93 = $l1 + 232; $t94 = ($l3 + 1) & 0xFFFFFFFF; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
} while (false);
do {
do {
$t95 = (($l22 & ((int)((($l19 & 255) === 6)))) === 0);
if ($t95) { break 1; }
$t96 = $l21 + 8; if ($t96 < 0 || $t96 + 1 > $__astroPHP_N) __oob($t96);
$t97 = ((ord($__astroPHP_M[$t96])) !== 5);
if ($t97) { break 1; }
$t98 = $l21; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$l23 = unpack('V', $__astroPHP_M, $t98)[1];
$t99 = $l21 + 12; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$l3 = unpack('V', $__astroPHP_M, $t99)[1];
$t100 = $l3; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$l5 = unpack('V', $__astroPHP_M, $t100)[1];
$t101 = ($l23 !== $l5);
if ($t101) { break 1; }
$t102 = $l1 + 308; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$l22 = unpack('V', $__astroPHP_M, $t102)[1];
$t103 = $l1 + 304; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$l25 = unpack('V', $__astroPHP_M, $t103)[1];
do {
do {
$t104 = $l3 + 4; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$l26 = unpack('V', $__astroPHP_M, $t104)[1];
$l19 = ($l26 + 4294967295) & 0xFFFFFFFF;
$l4 = ($l5 + 1) & 0xFFFFFFFF;
$t105 = ($l19 < $l4);
if ($t105) { break 1; }
$t106 = ($l19 > $l22);
if ($t106) { break 1; }
do {
$t107 = ($l4 === $l22);
if ($t107) { break 1; }
do {
$t108 = ($l4 === 0);
if ($t108) { break 1; }
$t109 = (($l25 + $l4) & 0xFFFFFFFF); if ($t109 < 0 || $t109 + 1 > $__astroPHP_N) __oob($t109);
$t110 = (__s32((__s8_32(ord($__astroPHP_M[$t109])))) <= __s32(4294967231));
if ($t110) { break 3; }
} while (false);
$t111 = ($l19 === $l22);
if ($t111) { break 1; }
$t112 = (($l25 + $l19) & 0xFFFFFFFF); if ($t112 < 0 || $t112 + 1 > $__astroPHP_N) __oob($t112);
$t113 = (__s32((__s8_32(ord($__astroPHP_M[$t112])))) <= __s32(4294967231));
if ($t113) { break 2; }
} while (false);
$t114 = $l3 + 28; if ($t114 < 0 || $t114 + 1 > $__astroPHP_N) __oob($t114);
$l22 = ord($__astroPHP_M[$t114]);
$t115 = $l3 + 24; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$l27 = unpack('V', $__astroPHP_M, $t115)[1];
$t116 = $l3 + 16; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$l28 = unpack('V', $__astroPHP_M, $t116)[1];
$t117 = $l3 + 12; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$l29 = unpack('V', $__astroPHP_M, $t117)[1];
$t118 = $l3 + 8; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$l30 = unpack('V', $__astroPHP_M, $t118)[1];
$t119 = $l21 + 4; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$l21 = unpack('V', $__astroPHP_M, $t119)[1];
$t120 = $l3 + 20; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$l31 = unpack('V', $__astroPHP_M, $t120)[1];
do {
$t121 = $l2 + 20; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$t122 = $l2 + 24; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$l3 = unpack('V', $__astroPHP_M, $t122)[1];
$t123 = ((unpack('V', $__astroPHP_M, $t121)[1]) !== $l3);
if ($t123) { break 1; }
$t124 = C752::f752(($l2 + 16) & 0xFFFFFFFF, $l3, 1);
$l3 = $t124 & 255;
$t125 = ($l3 !== 2);
if ($t125) { break 3; }
} while (false);
$t126 = $l2 + 16; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$t127 = $l2 + 20; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$l32 = unpack('V', $__astroPHP_M, $t127)[1];
$l3 = ((unpack('V', $__astroPHP_M, $t126)[1]) + (__mul32($l32, 52))) & 0xFFFFFFFF;
$t128 = $l3 + 48; $t129 = 4294967295; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$__astroPHP_M[$t128] = chr($t129 & 255); $__astroPHP_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroPHP_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroPHP_M[$t128 + 3] = chr(($t129 >> 24) & 255);
$t130 = $l3 + 44; $t131 = ($l19 - $l4) & 0xFFFFFFFF; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$__astroPHP_M[$t130] = chr($t131 & 255); $__astroPHP_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroPHP_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroPHP_M[$t130 + 3] = chr(($t131 >> 24) & 255);
$t132 = $l3 + 40; $t133 = ($l25 + $l4) & 0xFFFFFFFF; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$__astroPHP_M[$t132] = chr($t133 & 255); $__astroPHP_M[$t132 + 1] = chr(($t133 >> 8) & 255); $__astroPHP_M[$t132 + 2] = chr(($t133 >> 16) & 255); $__astroPHP_M[$t132 + 3] = chr(($t133 >> 24) & 255);
$t134 = $l3 + 36; $t135 = $l22; if ($t134 < 0 || $t134 + 1 > $__astroPHP_N) __oob($t134);
$__astroPHP_M[$t134] = chr($t135 & 255);
$t136 = $l3 + 32; $t137 = $l27; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$__astroPHP_M[$t136] = chr($t137 & 255); $__astroPHP_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroPHP_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroPHP_M[$t136 + 3] = chr(($t137 >> 24) & 255);
$t138 = $l3 + 28; $t139 = $l31; if ($t138 < 0 || $t138 + 4 > $__astroPHP_N) __oob($t138);
$__astroPHP_M[$t138] = chr($t139 & 255); $__astroPHP_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroPHP_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroPHP_M[$t138 + 3] = chr(($t139 >> 24) & 255);
$t140 = $l3 + 24; $t141 = $l28; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$__astroPHP_M[$t140] = chr($t141 & 255); $__astroPHP_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroPHP_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroPHP_M[$t140 + 3] = chr(($t141 >> 24) & 255);
$t142 = $l3 + 20; $t143 = $l29; if ($t142 < 0 || $t142 + 4 > $__astroPHP_N) __oob($t142);
$__astroPHP_M[$t142] = chr($t143 & 255); $__astroPHP_M[$t142 + 1] = chr(($t143 >> 8) & 255); $__astroPHP_M[$t142 + 2] = chr(($t143 >> 16) & 255); $__astroPHP_M[$t142 + 3] = chr(($t143 >> 24) & 255);
$t144 = $l3 + 16; $t145 = $l30; if ($t144 < 0 || $t144 + 4 > $__astroPHP_N) __oob($t144);
$__astroPHP_M[$t144] = chr($t145 & 255); $__astroPHP_M[$t144 + 1] = chr(($t145 >> 8) & 255); $__astroPHP_M[$t144 + 2] = chr(($t145 >> 16) & 255); $__astroPHP_M[$t144 + 3] = chr(($t145 >> 24) & 255);
$t146 = $l3 + 12; $t147 = $l26; if ($t146 < 0 || $t146 + 4 > $__astroPHP_N) __oob($t146);
$__astroPHP_M[$t146] = chr($t147 & 255); $__astroPHP_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroPHP_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroPHP_M[$t146 + 3] = chr(($t147 >> 24) & 255);
$t148 = $l3 + 8; $t149 = $l5; if ($t148 < 0 || $t148 + 4 > $__astroPHP_N) __oob($t148);
$__astroPHP_M[$t148] = chr($t149 & 255); $__astroPHP_M[$t148 + 1] = chr(($t149 >> 8) & 255); $__astroPHP_M[$t148 + 2] = chr(($t149 >> 16) & 255); $__astroPHP_M[$t148 + 3] = chr(($t149 >> 24) & 255);
$t150 = $l3 + 4; $t151 = $l21; if ($t150 < 0 || $t150 + 4 > $__astroPHP_N) __oob($t150);
$__astroPHP_M[$t150] = chr($t151 & 255); $__astroPHP_M[$t150 + 1] = chr(($t151 >> 8) & 255); $__astroPHP_M[$t150 + 2] = chr(($t151 >> 16) & 255); $__astroPHP_M[$t150 + 3] = chr(($t151 >> 24) & 255);
$t152 = $l3; $t153 = $l23; if ($t152 < 0 || $t152 + 4 > $__astroPHP_N) __oob($t152);
$__astroPHP_M[$t152] = chr($t153 & 255); $__astroPHP_M[$t152 + 1] = chr(($t153 >> 8) & 255); $__astroPHP_M[$t152 + 2] = chr(($t153 >> 16) & 255); $__astroPHP_M[$t152 + 3] = chr(($t153 >> 24) & 255);
$t154 = $l2 + 20; $t155 = ($l32 + 1) & 0xFFFFFFFF; if ($t154 < 0 || $t154 + 4 > $__astroPHP_N) __oob($t154);
$__astroPHP_M[$t154] = chr($t155 & 255); $__astroPHP_M[$t154 + 1] = chr(($t155 >> 8) & 255); $__astroPHP_M[$t154 + 2] = chr(($t155 >> 16) & 255); $__astroPHP_M[$t154 + 3] = chr(($t155 >> 24) & 255);
$l3 = 1;
break 4;
} while (false);
C1898::f1898($l25, $l22, $l4, $l19, 1080520);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l3 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t156 = $l2 + 36; if ($t156 < 0 || $t156 + 4 > $__astroPHP_N) __oob($t156);
$t157 = $l2 + 40; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$l3 = unpack('V', $__astroPHP_M, $t157)[1];
$t158 = ((unpack('V', $__astroPHP_M, $t156)[1]) !== $l3);
if ($t158) { break 1; }
$t159 = C153::f153(($l2 + 32) & 0xFFFFFFFF, $l3, 1);
$l3 = $t159 & 255;
$t160 = ($l3 !== 2);
if ($t160) { break 5; }
} while (false);
$t161 = $l2 + 32; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$t162 = $l2 + 36; if ($t162 < 0 || $t162 + 4 > $__astroPHP_N) __oob($t162);
$l3 = unpack('V', $__astroPHP_M, $t162)[1];
$l4 = ((unpack('V', $__astroPHP_M, $t161)[1]) + (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t163 = $l4 + 4; $t164 = $l21; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$__astroPHP_M[$t163] = chr($t164 & 255); $__astroPHP_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroPHP_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroPHP_M[$t163 + 3] = chr(($t164 >> 24) & 255);
$t165 = $l4; $t166 = $l19; if ($t165 < 0 || $t165 + 1 > $__astroPHP_N) __oob($t165);
$__astroPHP_M[$t165] = chr($t166 & 255);
$t167 = $l2 + 36; $t168 = ($l3 + 1) & 0xFFFFFFFF; if ($t167 < 0 || $t167 + 4 > $__astroPHP_N) __oob($t167);
$__astroPHP_M[$t167] = chr($t168 & 255); $__astroPHP_M[$t167 + 1] = chr(($t168 >> 8) & 255); $__astroPHP_M[$t167 + 2] = chr(($t168 >> 16) & 255); $__astroPHP_M[$t167 + 3] = chr(($t168 >> 24) & 255);
$l3 = 0;
} while (false);
$l5 = $l3;
$t169 = $l1 + 296; if ($t169 < 0 || $t169 + 8 > $__astroPHP_N) __oob($t169);
$l35 = unpack('P', $__astroPHP_M, $t169)[1];
$l3 = ($l35 & 0xFFFFFFFF);
$t170 = (($l3 & 255) < 2);
if ($t170) { break 2; }
$l3 = $l3;
$t171 = $l1 + 288; if ($t171 < 0 || $t171 + 8 > $__astroPHP_N) __oob($t171);
$l34 = unpack('P', $__astroPHP_M, $t171)[1];
$l35 = $l35;
$l4 = $l24;
$l5 = $l5;
$l21 = $l20;
$l38 = $l38;
$l33 = $l33;
$l19 = $l17;
$l17 = $l16;
$l16 = $l15;
$l37 = $l37;
$l36 = $l36;
$l15 = $l14;
$l14 = $l13;
$l13 = $l12;
$l12 = $l11;
$l11 = $l18;
$t172 = $l1 + 312; if ($t172 < 0 || $t172 + 4 > $__astroPHP_N) __oob($t172);
$t173 = ((unpack('V', $__astroPHP_M, $t172)[1]) === 0);
if ($t173) { continue 1; }
break;
}
} while (false);
$t174 = $l2 + 24; if ($t174 < 0 || $t174 + 8 > $__astroPHP_N) __oob($t174);
$t175 = $l0 + 8; $t176 = unpack('P', $__astroPHP_M, $t174)[1]; if ($t175 < 0 || $t175 + 8 > $__astroPHP_N) __oob($t175);
__st64($__astroPHP_M, $t175, $t176);
$t177 = $l2 + 16; if ($t177 < 0 || $t177 + 8 > $__astroPHP_N) __oob($t177);
$t178 = $l0; $t179 = unpack('P', $__astroPHP_M, $t177)[1]; if ($t178 < 0 || $t178 + 8 > $__astroPHP_N) __oob($t178);
__st64($__astroPHP_M, $t178, $t179);
$t180 = $l2 + 32; if ($t180 < 0 || $t180 + 8 > $__astroPHP_N) __oob($t180);
$t181 = $l0 + 16; $t182 = unpack('P', $__astroPHP_M, $t180)[1]; if ($t181 < 0 || $t181 + 8 > $__astroPHP_N) __oob($t181);
__st64($__astroPHP_M, $t181, $t182);
$t183 = $l2 + 40; if ($t183 < 0 || $t183 + 8 > $__astroPHP_N) __oob($t183);
$t184 = $l0 + 24; $t185 = unpack('P', $__astroPHP_M, $t183)[1]; if ($t184 < 0 || $t184 + 8 > $__astroPHP_N) __oob($t184);
__st64($__astroPHP_M, $t184, $t185);
$__astroPHP_G0 = ($l2 + 224) & 0xFFFFFFFF;
return;
} while (false);
C1790::f1790($l3 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
