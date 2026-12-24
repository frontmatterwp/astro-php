<?php
namespace AstroPHP\Internal\Generated;
final class C912 {
public static function f912($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l4 = ($__astroPHP_G0 - 144) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
do {
do {
do {
do {
do {
$t0 = $l2; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 3; } else { break 1; }
} while (false);
$t2 = $l2 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l5 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l2 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l5 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l5 = unpack('V', $__astroPHP_M, $t4)[1];
break 4;
} while (false);
$t5 = $l2 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l5 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l5 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l2 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l5 + 12; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l5 = unpack('V', $__astroPHP_M, $t7)[1];
break 3;
} while (false);
C1504::f1504(($l4 + 24) & 0xFFFFFFFF, $l2);
$t8 = $l4 + 24; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l4 + 28; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l1 + 304; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l1 + 308; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
C1741::f1741(($l4 + 16) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t8)[1], unpack('V', $__astroPHP_M, $t9)[1], unpack('V', $__astroPHP_M, $t10)[1], unpack('V', $__astroPHP_M, $t11)[1]);
$t12 = $l4 + 16; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l2 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l4 + 20; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l5 = unpack('V', $__astroPHP_M, $t13)[1];
break 2;
} while (false);
C1504::f1504(($l4 + 40) & 0xFFFFFFFF, $l2);
$t14 = $l4 + 40; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l4 + 44; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l1 + 304; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l1 + 308; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
C1741::f1741(($l4 + 32) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t14)[1], unpack('V', $__astroPHP_M, $t15)[1], unpack('V', $__astroPHP_M, $t16)[1], unpack('V', $__astroPHP_M, $t17)[1]);
$t18 = $l4 + 32; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l2 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l4 + 36; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l5 = unpack('V', $__astroPHP_M, $t19)[1];
} while (false);
$t20 = $l4 + 52; $t21 = $l5; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l4 + 48; $t23 = $l2; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l4 + 84; $t25 = 14; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l4 + 80; $t27 = ($l4 + 48) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
C1858::f1858(($l4 + 56) & 0xFFFFFFFF, 1048705, ($l4 + 80) & 0xFFFFFFFF);
$t28 = $l1 + 308; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l5 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = $l1 + 304; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l6 = unpack('V', $__astroPHP_M, $t29)[1];
do {
do {
$t30 = $l1 + 548; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l2 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = ($l2 === 0);
if ($t31) { break 1; }
do {
do {
$t32 = ($l5 > $l2);
if ($t32) { break 1; }
$l7 = (int)(($l5 === $l2));
break 2;
} while (false);
$t33 = (($l6 + $l2) & 0xFFFFFFFF); if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$l7 = (int)((__s32((__s8_32(ord($__astroPHP_M[$t33])))) > __s32(4294967231)));
} while (false);
$t34 = $l7;
if ($t34) { break 1; }
$l6 = 0;
break 2;
} while (false);
$l5 = ($l5 - $l2) & 0xFFFFFFFF;
$l6 = ($l6 + $l2) & 0xFFFFFFFF;
} while (false);
$l5 = $l5;
do {
do {
do {
$l6 = $l6;
$t35 = ($l6 === 0);
if ($t35) { break 1; }
C1864::f1864(($l4 + 80) & 0xFFFFFFFF, ($l4 + 56) & 0xFFFFFFFF, $l6, $l5);
C136::f136(($l4 + 68) & 0xFFFFFFFF, ($l4 + 80) & 0xFFFFFFFF);
$t36 = $l4 + 68; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = ((unpack('V', $__astroPHP_M, $t36)[1]) !== 1);
if ($t37) { break 1; }
$t38 = $l1 + 48; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = $l4 + 72; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l7 = ((unpack('V', $__astroPHP_M, $t39)[1]) + $l2) & 0xFFFFFFFF;
$t40 = $l1 + 56; $t41 = ((unpack('V', $__astroPHP_M, $t38)[1]) + $l7) & 0xFFFFFFFF; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l1 + 548; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l8 = unpack('V', $__astroPHP_M, $t42)[1];
do {
do {
$t43 = $l3;
if ($t43) { break 1; }
C151::f151(($l4 + 80) & 0xFFFFFFFF, $l1);
$t44 = $l4 + 80; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
$l11 = unpack('P', $__astroPHP_M, $t44)[1];
$t45 = $l4 + 88; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
$l12 = unpack('P', $__astroPHP_M, $t45)[1];
break 2;
} while (false);
$t46 = $l1 + 64; $t47 = $l7; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = C461::f461($l1);
$l2 = $t48;
$t49 = $l1 + 208; $t50 = $l2; if ($t49 < 0 || $t49 + 1 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255);
$t51 = $l1 + 72; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
$l12 = ((unpack('P', $__astroPHP_M, $t51)[1]) & -256) | ($l2 & 255);
$t52 = $l1 + 72; $t53 = $l12; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
$t54 = $l1 + 56; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = $l1 + 48; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$t56 = $l1 + 64; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
$l13 = unpack('P', $__astroPHP_M, $t56)[1];
$l11 = (((((unpack('V', $__astroPHP_M, $t54)[1]) - (unpack('V', $__astroPHP_M, $t55)[1])) & 0xFFFFFFFF)) << (32 & 63)) | ($l13 & 4294967295);
$t57 = $l1 + 64; $t58 = $l11; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
__st64($__astroPHP_M, $t57, $t58);
do {
$t59 = $l1 + 200; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l2 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = $l1 + 184; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$l9 = unpack('V', $__astroPHP_M, $t60)[1];
$t61 = ($l2 >= $l9);
if ($t61) { break 1; }
$l3 = ($l13 & 0xFFFFFFFF);
$l2 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
$l5 = ((($l9 << (4 & 31)) & 0xFFFFFFFF) - $l2) & 0xFFFFFFFF;
$t62 = $l1 + 180; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l2 = ((($l2 + (unpack('V', $__astroPHP_M, $t62)[1])) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
$t63 = $l2; $t64 = $l3; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = (($l2 + 5) & 0xFFFFFFFF); $t66 = 0; if ($t65 < 0 || $t65 + 1 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255);
$l6 = ($l5 + 4294967280) & 0xFFFFFFFF;
$l5 = $l6;
$l2 = ($l2 + 16) & 0xFFFFFFFF;
$t67 = $l6;
if ($t67) { continue 1; }
break;
}
$t68 = $l1 + 200; $t69 = $l9; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
} while (false);
$t70 = $l1 + 72; $t71 = 0; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
__st64($__astroPHP_M, $t70, $t71);
$t72 = $l1 + 64; $t73 = 0; if ($t72 < 0 || $t72 + 8 > $__astroPHP_N) __oob($t72);
__st64($__astroPHP_M, $t72, $t73);
$t74 = $l1 + 204; $t75 = 0; if ($t74 < 0 || $t74 + 2 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255);
$l11 = $l11;
$l12 = $l12;
} while (false);
$t76 = $l1 + 288; $t77 = $l11; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
__st64($__astroPHP_M, $t76, $t77);
$t78 = $l1 + 296; $t79 = $l12; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
__st64($__astroPHP_M, $t78, $t79);
$t80 = ($l7 <= $l8);
if ($t80) { break 1; }
$t81 = $l1 + 304; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$t82 = $l1 + 308; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
C1741::f1741(($l4 + 8) & 0xFFFFFFFF, $l8, $l7, unpack('V', $__astroPHP_M, $t81)[1], unpack('V', $__astroPHP_M, $t82)[1]);
$t83 = $l4 + 12; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l5 = unpack('V', $__astroPHP_M, $t83)[1];
$t84 = $l4 + 8; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l6 = unpack('V', $__astroPHP_M, $t84)[1];
do {
do {
$t85 = $l1 + 544; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l10 = unpack('V', $__astroPHP_M, $t85)[1];
$t86 = $l10 + 8; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$l3 = unpack('V', $__astroPHP_M, $t86)[1];
$t87 = $l3 + 16; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$l9 = unpack('V', $__astroPHP_M, $t87)[1];
$t88 = ($l9 >= 28);
if ($t88) { break 1; }
$l2 = 0;
break 2;
} while (false);
$l2 = 0;
$l9 = (($l9 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t89 = $l3; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$t90 = ($l9 < (unpack('V', $__astroPHP_M, $t89)[1]));
if ($t90) { break 1; }
$t91 = $l3 + 16; $t92 = $l9; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$l2 = $l9;
} while (false);
$l3 = $l2;
$l2 = $l3;
do {
$t93 = $l3;
if ($t93) { break 1; }
$t94 = C1786::f1786($l10, 4, 28);
$l2 = $t94;
} while (false);
$l2 = $l2;
$t95 = ($l2 === 0);
if ($t95) { break 3; }
$t96 = $l2 + 24; $t97 = 4294967295; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l2 + 20; $t99 = $l5; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255); $__astroPHP_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroPHP_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroPHP_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l2 + 16; $t101 = $l6; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255); $__astroPHP_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroPHP_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroPHP_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l2 + 12; $t103 = $l5; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroPHP_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroPHP_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l2 + 8; $t105 = $l6; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255); $__astroPHP_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroPHP_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroPHP_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l2 + 4; $t107 = $l7; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255); $__astroPHP_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroPHP_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroPHP_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l2; $t109 = $l8; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
do {
do {
$t110 = $l1 + 544; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$l6 = unpack('V', $__astroPHP_M, $t110)[1];
$t111 = $l6 + 8; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$l5 = unpack('V', $__astroPHP_M, $t111)[1];
$t112 = $l5 + 16; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$l3 = unpack('V', $__astroPHP_M, $t112)[1];
$t113 = ($l3 >= 8);
if ($t113) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l3 = (($l3 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t114 = $l5; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$t115 = ($l3 < (unpack('V', $__astroPHP_M, $t114)[1]));
if ($t115) { break 1; }
$t116 = $l5 + 16; $t117 = $l3; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$__astroPHP_M[$t116] = chr($t117 & 255); $__astroPHP_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroPHP_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroPHP_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$l1 = $l3;
} while (false);
$l5 = $l1;
$l1 = $l5;
do {
$t118 = $l5;
if ($t118) { break 1; }
$t119 = C1786::f1786($l6, 4, 8);
$l1 = $t119;
} while (false);
$l1 = $l1;
$t120 = ($l1 === 0);
if ($t120) { break 3; }
$t121 = $l1 + 4; $t122 = $l2; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$__astroPHP_M[$t121] = chr($t122 & 255); $__astroPHP_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroPHP_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroPHP_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$t123 = $l1; $t124 = 0; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$__astroPHP_M[$t123] = chr($t124 & 255); $__astroPHP_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroPHP_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroPHP_M[$t123 + 3] = chr(($t124 >> 24) & 255);
$l2 = $l1;
$l5 = 1;
$l1 = $l6;
break 2;
} while (false);
$l2 = 4;
$l5 = 0;
$t125 = $l1 + 544; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$l1 = unpack('V', $__astroPHP_M, $t125)[1];
} while (false);
$t126 = $l0 + 12; $t127 = $l1; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$__astroPHP_M[$t126] = chr($t127 & 255); $__astroPHP_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroPHP_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroPHP_M[$t126 + 3] = chr(($t127 >> 24) & 255);
$l1 = $l5;
$t128 = $l0 + 8; $t129 = $l1; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$__astroPHP_M[$t128] = chr($t129 & 255); $__astroPHP_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroPHP_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroPHP_M[$t128 + 3] = chr(($t129 >> 24) & 255);
$t130 = $l0 + 4; $t131 = $l1; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$__astroPHP_M[$t130] = chr($t131 & 255); $__astroPHP_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroPHP_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroPHP_M[$t130 + 3] = chr(($t131 >> 24) & 255);
$t132 = $l0; $t133 = $l2; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$__astroPHP_M[$t132] = chr($t133 & 255); $__astroPHP_M[$t132 + 1] = chr(($t133 >> 8) & 255); $__astroPHP_M[$t132 + 2] = chr(($t133 >> 16) & 255); $__astroPHP_M[$t132 + 3] = chr(($t133 >> 24) & 255);
C132::f132(($l4 + 56) & 0xFFFFFFFF);
C106::f106(($l4 + 56) & 0xFFFFFFFF);
$__astroPHP_G0 = ($l4 + 144) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
