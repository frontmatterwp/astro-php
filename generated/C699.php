<?php
namespace AstroPHP\Internal\Generated;
final class C699 {
public static function f699($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l3 = ($__astroPHP_G0 - 240) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 207; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l4 = ord($__astroPHP_M[$t0]);
$t1 = $l1 + 288; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = unpack('V', $__astroPHP_M, $t1)[1];
do {
$t2 = $l1 + 296; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = ((ord($__astroPHP_M[$t2])) !== 168);
if ($t3) { break 1; }
C496::f496(($l3 + 128) & 0xFFFFFFFF, $l1);
do {
$t4 = C1565::f1565($l2);
$t5 = $t4;
if ($t5) { break 1; }
C1615::f1615(($l3 + 40) & 0xFFFFFFFF, ($l3 + 128) & 0xFFFFFFFF);
$t6 = $l3 + 44; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l6 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = ($l6 === 0);
if ($t7) { break 1; }
$l7 = ($l1 + 320) & 0xFFFFFFFF;
$l6 = __mul32($l6, 20);
$t8 = $l3 + 40; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l8 = unpack('V', $__astroPHP_M, $t8)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = $l6;
$l8 = $l8;
$t9 = $l8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = (($l8 + 4) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = C684::f684(unpack('V', $__astroPHP_M, $t9)[1], unpack('V', $__astroPHP_M, $t10)[1]);
$l10 = $t11;
do {
$t12 = $l1 + 328; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l6 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l1 + 320; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = ($l6 !== (unpack('V', $__astroPHP_M, $t13)[1]));
if ($t14) { break 1; }
C201::f201($l7);
} while (false);
$t15 = $l1 + 324; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = (((unpack('V', $__astroPHP_M, $t15)[1]) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t17 = $l10; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 328; $t19 = ($l6 + 1) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$l9 = ($l9 + 4294967276) & 0xFFFFFFFF;
$l6 = $l9;
$l8 = ($l8 + 20) & 0xFFFFFFFF;
$t20 = $l9;
if ($t20) { continue 1; }
break;
}
} while (false);
$t21 = $l3 + 128; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l6 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l3 + 132; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l10 = ($l6 + (__mul32((unpack('V', $__astroPHP_M, $t22)[1]), 20))) & 0xFFFFFFFF;
$t23 = $l3 + 220; $t24 = $l10; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l3 + 216; $t26 = $l6; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$l6 = $l6;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l16 = $l16;
do {
do {
$l6 = $l6;
$t27 = ($l6 !== $l10);
if ($t27) { break 1; }
$l9 = 255;
$l16 = $l16;
$l6 = $l6;
break 2;
} while (false);
$l8 = ($l6 + 20) & 0xFFFFFFFF;
$t28 = $l3 + 216; $t29 = $l8; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l6 + 8; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$l9 = ord($__astroPHP_M[$t30]);
$t31 = $l6; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
$l16 = unpack('P', $__astroPHP_M, $t31)[1];
$t32 = $l6 + 16; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = $l3 + 55; $t34 = unpack('V', $__astroPHP_M, $t32)[1]; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l6 + 9; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$t36 = $l3 + 48; $t37 = unpack('P', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
$l9 = $l9;
$l16 = $l16;
$l6 = $l8;
} while (false);
$l8 = $l6;
$l16 = $l16;
do {
$l9 = $l9;
$t38 = (($l9 & 255) === 255);
if ($t38) { break 1; }
do {
$t39 = $l2 + 4; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l6 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = $l2 + 8; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = ($l6 !== (unpack('V', $__astroPHP_M, $t40)[1]));
if ($t41) { break 1; }
C280::f280($l2, ($l3 + 216) & 0xFFFFFFFF);
} while (false);
$t42 = $l2 + 4; $t43 = ($l6 + 1) & 0xFFFFFFFF; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l2; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l6 = ((unpack('V', $__astroPHP_M, $t44)[1]) + (__mul32($l6, 20))) & 0xFFFFFFFF;
$t45 = $l6 + 8; $t46 = $l9; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255);
$t47 = $l6; $t48 = $l16; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
__st64($__astroPHP_M, $t47, $t48);
$t49 = $l3 + 48; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$t50 = $l6 + 9; $t51 = unpack('P', $__astroPHP_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
__st64($__astroPHP_M, $t50, $t51);
$t52 = $l3 + 55; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = $l6 + 16; $t54 = unpack('V', $__astroPHP_M, $t52)[1]; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$l16 = $l16;
$l6 = $l8;
continue 2;
} while (false);
break;
}
$t55 = ($l8 === $l10);
if ($t55) { break 1; }
$l6 = $l8;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l6;
$t56 = (($l6 + 8) & 0xFFFFFFFF); if ($t56 < 0 || $t56 + 1 > $__astroPHP_N) __oob($t56);
$t57 = ((ord($__astroPHP_M[$t56])) === 255);
if ($t57) { break 2; }
$l8 = ($l6 + 20) & 0xFFFFFFFF;
$l6 = $l8;
$t58 = ($l8 !== $l10);
if ($t58) { continue 1; }
break;
}
} while (false);
$t59 = $l1 + 288; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
$l16 = unpack('P', $__astroPHP_M, $t59)[1];
$t60 = $l1 + 296; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
$l17 = unpack('P', $__astroPHP_M, $t60)[1];
$t61 = $l1 + 312; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
$l18 = unpack('P', $__astroPHP_M, $t61)[1];
$t62 = $l1 + 312; $t63 = 0; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l3 + 104; $t65 = $l17; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
__st64($__astroPHP_M, $t64, $t65);
$t66 = $l3 + 96; $t67 = $l16; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
__st64($__astroPHP_M, $t66, $t67);
$t68 = $l1 + 72; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
$t69 = $l3 + 56; $t70 = unpack('P', $__astroPHP_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
__st64($__astroPHP_M, $t69, $t70);
$t71 = $l1 + 64; if ($t71 < 0 || $t71 + 8 > $__astroPHP_N) __oob($t71);
$t72 = $l3 + 48; $t73 = unpack('P', $__astroPHP_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroPHP_N) __oob($t72);
__st64($__astroPHP_M, $t72, $t73);
$t74 = $l1 + 328; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$t75 = $l3 + 124; $t76 = unpack('V', $__astroPHP_M, $t74)[1]; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l1 + 548; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$t78 = $l3 + 120; $t79 = unpack('V', $__astroPHP_M, $t77)[1]; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l1 + 206; if ($t80 < 0 || $t80 + 2 > $__astroPHP_N) __oob($t80);
$t81 = $l3 + 84; $t82 = (ord($__astroPHP_M[$t80]) | (ord($__astroPHP_M[$t80 + 1]) << 8)); if ($t81 < 0 || $t81 + 2 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255); $__astroPHP_M[$t81 + 1] = chr(($t82 >> 8) & 255);
$t83 = $l1 + 36; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$t84 = $l3 + 80; $t85 = unpack('V', $__astroPHP_M, $t83)[1]; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255); $__astroPHP_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroPHP_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroPHP_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l1 + 56; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$t87 = $l3 + 76; $t88 = unpack('V', $__astroPHP_M, $t86)[1]; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255); $__astroPHP_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroPHP_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroPHP_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l1 + 160; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$l6 = unpack('V', $__astroPHP_M, $t89)[1];
$t90 = $l3 + 68; $t91 = $l6; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255); $__astroPHP_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroPHP_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroPHP_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l3 + 64; $t93 = ($l6) ? 2147483649 : 2147483648; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroPHP_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroPHP_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l3 + 112; $t95 = $l18; if ($t94 < 0 || $t94 + 8 > $__astroPHP_N) __oob($t94);
__st64($__astroPHP_M, $t94, $t95);
$l11 = ($l3 + 112) & 0xFFFFFFFF;
$l12 = ($l3 + 64) & 0xFFFFFFFF;
$l7 = ($l16 & 0xFFFFFFFF);
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$l9 = ($l17 & 0xFFFFFFFF);
$l6 = (($l9 + 4294967257) & 0xFFFFFFFF) & 255;
$l8 = (int)(($l6 < 43));
$l13 = $l8 & ((int)(($l6 === 42)));
$l14 = $l8 & ((int)(($l6 === 0)));
$l6 = $l8 & ((int)(($l6 === 10)));
$l10 = $l13 | ($l14 | $l6);
$t96 = ($l10 === 0);
if ($t96) { break 1; }
do {
$t97 = (((($l9 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t97) { break 1; }
$t98 = $l1 + 298; if ($t98 < 0 || $t98 + 1 > $__astroPHP_N) __oob($t98);
$t99 = (((ord($__astroPHP_M[$t98])) & 1) === 0);
if ($t99) { break 1; }
C150::f150($l1, $l7, ((__shru64($l16, 32)) & 0xFFFFFFFF));
} while (false);
$t100 = $l1 + 292; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$t101 = $l1 + 548; $t102 = unpack('V', $__astroPHP_M, $t100)[1]; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255); $__astroPHP_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroPHP_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroPHP_M[$t101 + 3] = chr(($t102 >> 24) & 255);
C151::f151(($l3 + 128) & 0xFFFFFFFF, $l1);
$t103 = $l3 + 128; if ($t103 < 0 || $t103 + 8 > $__astroPHP_N) __oob($t103);
$l17 = unpack('P', $__astroPHP_M, $t103)[1];
$t104 = $l3 + 136; if ($t104 < 0 || $t104 + 8 > $__astroPHP_N) __oob($t104);
$l16 = unpack('P', $__astroPHP_M, $t104)[1];
$t105 = $l1 + 296; $t106 = $l16; if ($t105 < 0 || $t105 + 8 > $__astroPHP_N) __oob($t105);
__st64($__astroPHP_M, $t105, $t106);
$t107 = $l1 + 288; $t108 = $l17; if ($t107 < 0 || $t107 + 8 > $__astroPHP_N) __oob($t107);
__st64($__astroPHP_M, $t107, $t108);
do {
$t109 = (((int)((($l16 & 256) === 0))) === 0);
if ($t109) { break 1; }
do {
do {
$l8 = (($l16 & 0xFFFFFFFF)) & 255;
$t110 = $l6 & ((int)(($l8 === 9)));
if ($t110) { break 1; }
$t111 = $l14 & ((int)(($l8 === 22)));
if ($t111) { break 2; }
$t112 = ($l13 === 0);
if ($t112) { break 3; }
C1615::f1615(($l3 + 16) & 0xFFFFFFFF, $l2);
do {
$t113 = $l3 + 20; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$l6 = unpack('V', $__astroPHP_M, $t113)[1];
$t114 = ($l6 === 0);
if ($t114) { break 1; }
$l10 = ($l1 + 320) & 0xFFFFFFFF;
$l6 = __mul32($l6, 20);
$t115 = $l3 + 16; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$l2 = unpack('V', $__astroPHP_M, $t115)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l6;
$l2 = $l2;
$t116 = $l2; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$t117 = (($l2 + 4) & 0xFFFFFFFF); if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$t118 = C646::f646(unpack('V', $__astroPHP_M, $t116)[1], unpack('V', $__astroPHP_M, $t117)[1]);
$l9 = $t118;
do {
$t119 = $l1 + 328; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$l6 = unpack('V', $__astroPHP_M, $t119)[1];
$t120 = $l1 + 320; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$t121 = ($l6 !== (unpack('V', $__astroPHP_M, $t120)[1]));
if ($t121) { break 1; }
C201::f201($l10);
} while (false);
$t122 = $l1 + 324; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$t123 = (((unpack('V', $__astroPHP_M, $t122)[1]) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t124 = $l9; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$__astroPHP_M[$t123] = chr($t124 & 255); $__astroPHP_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroPHP_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroPHP_M[$t123 + 3] = chr(($t124 >> 24) & 255);
$t125 = $l1 + 328; $t126 = ($l6 + 1) & 0xFFFFFFFF; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$__astroPHP_M[$t125] = chr($t126 & 255); $__astroPHP_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroPHP_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroPHP_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$l8 = ($l8 + 4294967276) & 0xFFFFFFFF;
$l6 = $l8;
$l2 = ($l2 + 20) & 0xFFFFFFFF;
$t127 = $l8;
if ($t127) { continue 1; }
break;
}
} while (false);
$t128 = $l3 + 144; $t129 = 0; if ($t128 < 0 || $t128 + 2 > $__astroPHP_N) __oob($t128);
$__astroPHP_M[$t128] = chr($t129 & 255); $__astroPHP_M[$t128 + 1] = chr(($t129 >> 8) & 255);
$t130 = $l3 + 128; $t131 = 0; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$__astroPHP_M[$t130] = chr($t131 & 255); $__astroPHP_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroPHP_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroPHP_M[$t130 + 3] = chr(($t131 >> 24) & 255);
C705::f705(($l3 + 8) & 0xFFFFFFFF, $l1, $l7, ($l3 + 128) & 0xFFFFFFFF);
$l8 = 1;
$t132 = $l3 + 12; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$l6 = unpack('V', $__astroPHP_M, $t132)[1];
$l2 = 66;
break 13;
} while (false);
$t133 = $l1 + 548; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$l10 = unpack('V', $__astroPHP_M, $t133)[1];
do {
do {
$t134 = $l1 + 544; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$l8 = unpack('V', $__astroPHP_M, $t134)[1];
$t135 = $l8 + 8; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$l9 = unpack('V', $__astroPHP_M, $t135)[1];
$t136 = $l9 + 16; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$l4 = unpack('V', $__astroPHP_M, $t136)[1];
$t137 = ($l4 >= 12);
if ($t137) { break 1; }
$l6 = 0;
break 2;
} while (false);
$l6 = 0;
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t138 = $l9; if ($t138 < 0 || $t138 + 4 > $__astroPHP_N) __oob($t138);
$t139 = ($l4 < (unpack('V', $__astroPHP_M, $t138)[1]));
if ($t139) { break 1; }
$t140 = $l9 + 16; $t141 = $l4; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$__astroPHP_M[$t140] = chr($t141 & 255); $__astroPHP_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroPHP_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroPHP_M[$t140 + 3] = chr(($t141 >> 24) & 255);
$l6 = $l4;
} while (false);
$l9 = $l6;
$l6 = $l9;
do {
$t142 = $l9;
if ($t142) { break 1; }
$t143 = C1786::f1786($l8, 4, 12);
$l6 = $t143;
} while (false);
$l6 = $l6;
$t144 = ($l6 === 0);
if ($t144) { break 10; }
$t145 = $l6 + 8; $t146 = 0; if ($t145 < 0 || $t145 + 1 > $__astroPHP_N) __oob($t145);
$__astroPHP_M[$t145] = chr($t146 & 255);
$t147 = $l6 + 4; $t148 = $l10; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$__astroPHP_M[$t147] = chr($t148 & 255); $__astroPHP_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroPHP_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroPHP_M[$t147 + 3] = chr(($t148 >> 24) & 255);
$t149 = $l6; $t150 = $l7; if ($t149 < 0 || $t149 + 4 > $__astroPHP_N) __oob($t149);
$__astroPHP_M[$t149] = chr($t150 & 255); $__astroPHP_M[$t149 + 1] = chr(($t150 >> 8) & 255); $__astroPHP_M[$t149 + 2] = chr(($t150 >> 16) & 255); $__astroPHP_M[$t149 + 3] = chr(($t150 >> 24) & 255);
$t151 = $l3 + 144; $t152 = 64; if ($t151 < 0 || $t151 + 2 > $__astroPHP_N) __oob($t151);
$__astroPHP_M[$t151] = chr($t152 & 255); $__astroPHP_M[$t151 + 1] = chr(($t152 >> 8) & 255);
$t153 = $l3 + 140; $t154 = $l8; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$__astroPHP_M[$t153] = chr($t154 & 255); $__astroPHP_M[$t153 + 1] = chr(($t154 >> 8) & 255); $__astroPHP_M[$t153 + 2] = chr(($t154 >> 16) & 255); $__astroPHP_M[$t153 + 3] = chr(($t154 >> 24) & 255);
$t155 = $l3 + 132; $t156 = 4294967297; if ($t155 < 0 || $t155 + 8 > $__astroPHP_N) __oob($t155);
__st64($__astroPHP_M, $t155, $t156);
$t157 = $l3 + 128; $t158 = $l6; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$__astroPHP_M[$t157] = chr($t158 & 255); $__astroPHP_M[$t157 + 1] = chr(($t158 >> 8) & 255); $__astroPHP_M[$t157 + 2] = chr(($t158 >> 16) & 255); $__astroPHP_M[$t157 + 3] = chr(($t158 >> 24) & 255);
$t159 = $l2 + 8; if ($t159 < 0 || $t159 + 8 > $__astroPHP_N) __oob($t159);
$t160 = $l3 + 224; $t161 = unpack('P', $__astroPHP_M, $t159)[1]; if ($t160 < 0 || $t160 + 8 > $__astroPHP_N) __oob($t160);
__st64($__astroPHP_M, $t160, $t161);
$t162 = $l2; if ($t162 < 0 || $t162 + 8 > $__astroPHP_N) __oob($t162);
$t163 = $l3 + 216; $t164 = unpack('P', $__astroPHP_M, $t162)[1]; if ($t163 < 0 || $t163 + 8 > $__astroPHP_N) __oob($t163);
__st64($__astroPHP_M, $t163, $t164);
$t165 = C544::f544($l1, $l5, 0, ($l3 + 128) & 0xFFFFFFFF, ($l3 + 216) & 0xFFFFFFFF);
$l10 = $t165;
$l1 = 65;
break 13;
} while (false);
C1615::f1615($l3, $l2);
do {
$t166 = $l3 + 4; if ($t166 < 0 || $t166 + 4 > $__astroPHP_N) __oob($t166);
$l6 = unpack('V', $__astroPHP_M, $t166)[1];
$t167 = ($l6 === 0);
if ($t167) { break 1; }
$l10 = ($l1 + 320) & 0xFFFFFFFF;
$l6 = __mul32($l6, 20);
$t168 = $l3; if ($t168 < 0 || $t168 + 4 > $__astroPHP_N) __oob($t168);
$l2 = unpack('V', $__astroPHP_M, $t168)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l6;
$l2 = $l2;
$t169 = $l2; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
$t170 = (($l2 + 4) & 0xFFFFFFFF); if ($t170 < 0 || $t170 + 4 > $__astroPHP_N) __oob($t170);
$t171 = C646::f646(unpack('V', $__astroPHP_M, $t169)[1], unpack('V', $__astroPHP_M, $t170)[1]);
$l9 = $t171;
do {
$t172 = $l1 + 328; if ($t172 < 0 || $t172 + 4 > $__astroPHP_N) __oob($t172);
$l6 = unpack('V', $__astroPHP_M, $t172)[1];
$t173 = $l1 + 320; if ($t173 < 0 || $t173 + 4 > $__astroPHP_N) __oob($t173);
$t174 = ($l6 !== (unpack('V', $__astroPHP_M, $t173)[1]));
if ($t174) { break 1; }
C201::f201($l10);
} while (false);
$t175 = $l1 + 324; if ($t175 < 0 || $t175 + 4 > $__astroPHP_N) __oob($t175);
$t176 = (((unpack('V', $__astroPHP_M, $t175)[1]) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t177 = $l9; if ($t176 < 0 || $t176 + 4 > $__astroPHP_N) __oob($t176);
$__astroPHP_M[$t176] = chr($t177 & 255); $__astroPHP_M[$t176 + 1] = chr(($t177 >> 8) & 255); $__astroPHP_M[$t176 + 2] = chr(($t177 >> 16) & 255); $__astroPHP_M[$t176 + 3] = chr(($t177 >> 24) & 255);
$t178 = $l1 + 328; $t179 = ($l6 + 1) & 0xFFFFFFFF; if ($t178 < 0 || $t178 + 4 > $__astroPHP_N) __oob($t178);
$__astroPHP_M[$t178] = chr($t179 & 255); $__astroPHP_M[$t178 + 1] = chr(($t179 >> 8) & 255); $__astroPHP_M[$t178 + 2] = chr(($t179 >> 16) & 255); $__astroPHP_M[$t178 + 3] = chr(($t179 >> 24) & 255);
$l8 = ($l8 + 4294967276) & 0xFFFFFFFF;
$l6 = $l8;
$l2 = ($l2 + 20) & 0xFFFFFFFF;
$t180 = $l8;
if ($t180) { continue 1; }
break;
}
} while (false);
do {
$t181 = $l1 + 296; if ($t181 < 0 || $t181 + 1 > $__astroPHP_N) __oob($t181);
$t182 = ((ord($__astroPHP_M[$t181])) === 22);
if ($t182) { break 1; }
C149::f149($l1, 22);
} while (false);
do {
$t183 = $l1 + 298; if ($t183 < 0 || $t183 + 1 > $__astroPHP_N) __oob($t183);
$t184 = ((ord($__astroPHP_M[$t183])) !== 1);
if ($t184) { break 1; }
$t185 = $l1 + 288; if ($t185 < 0 || $t185 + 8 > $__astroPHP_N) __oob($t185);
$l16 = unpack('P', $__astroPHP_M, $t185)[1];
C150::f150($l1, ($l16 & 0xFFFFFFFF), ((__shru64($l16, 32)) & 0xFFFFFFFF));
} while (false);
$t186 = $l1 + 292; if ($t186 < 0 || $t186 + 4 > $__astroPHP_N) __oob($t186);
$t187 = $l1 + 548; $t188 = unpack('V', $__astroPHP_M, $t186)[1]; if ($t187 < 0 || $t187 + 4 > $__astroPHP_N) __oob($t187);
$__astroPHP_M[$t187] = chr($t188 & 255); $__astroPHP_M[$t187 + 1] = chr(($t188 >> 8) & 255); $__astroPHP_M[$t187 + 2] = chr(($t188 >> 16) & 255); $__astroPHP_M[$t187 + 3] = chr(($t188 >> 24) & 255);
C151::f151(($l3 + 128) & 0xFFFFFFFF, $l1);
$t189 = $l3 + 128; if ($t189 < 0 || $t189 + 8 > $__astroPHP_N) __oob($t189);
$l16 = unpack('P', $__astroPHP_M, $t189)[1];
$t190 = $l3 + 136; if ($t190 < 0 || $t190 + 8 > $__astroPHP_N) __oob($t190);
$l17 = unpack('P', $__astroPHP_M, $t190)[1];
$t191 = $l1 + 296; $t192 = $l17; if ($t191 < 0 || $t191 + 8 > $__astroPHP_N) __oob($t191);
__st64($__astroPHP_M, $t191, $t192);
$t193 = $l1 + 288; $t194 = $l16; if ($t193 < 0 || $t193 + 8 > $__astroPHP_N) __oob($t193);
__st64($__astroPHP_M, $t193, $t194);
do {
$l6 = (($l17 & 0xFFFFFFFF)) & 255;
$t195 = ($l6 !== 143);
if ($t195) { break 1; }
$t196 = $l1 + 548; $t197 = __shru64($l16, 32); if ($t196 < 0 || $t196 + 4 > $__astroPHP_N) __oob($t196);
$__astroPHP_M[$t196] = chr($t197 & 255); $__astroPHP_M[$t196 + 1] = chr(($t197 >> 8) & 255); $__astroPHP_M[$t196 + 2] = chr(($t197 >> 16) & 255); $__astroPHP_M[$t196 + 3] = chr(($t197 >> 24) & 255);
C151::f151(($l3 + 128) & 0xFFFFFFFF, $l1);
$t198 = $l3 + 128; if ($t198 < 0 || $t198 + 8 > $__astroPHP_N) __oob($t198);
$l16 = unpack('P', $__astroPHP_M, $t198)[1];
$t199 = $l3 + 136; if ($t199 < 0 || $t199 + 8 > $__astroPHP_N) __oob($t199);
$t200 = $l1 + 296; $t201 = unpack('P', $__astroPHP_M, $t199)[1]; if ($t200 < 0 || $t200 + 8 > $__astroPHP_N) __oob($t200);
__st64($__astroPHP_M, $t200, $t201);
$t202 = $l1 + 288; $t203 = $l16; if ($t202 < 0 || $t202 + 8 > $__astroPHP_N) __oob($t202);
__st64($__astroPHP_M, $t202, $t203);
} while (false);
$l6 = (int)(($l6 === 143));
C541::f541(($l3 + 128) & 0xFFFFFFFF, $l1, 5, 1, $l6);
$t204 = $l3 + 232; $t205 = 0; if ($t204 < 0 || $t204 + 2 > $__astroPHP_N) __oob($t204);
$__astroPHP_M[$t204] = chr($t205 & 255); $__astroPHP_M[$t204 + 1] = chr(($t205 >> 8) & 255);
$t206 = $l3 + 216; $t207 = 0; if ($t206 < 0 || $t206 + 4 > $__astroPHP_N) __oob($t206);
$__astroPHP_M[$t206] = chr($t207 & 255); $__astroPHP_M[$t206 + 1] = chr(($t207 >> 8) & 255); $__astroPHP_M[$t206 + 2] = chr(($t207 >> 16) & 255); $__astroPHP_M[$t206 + 3] = chr(($t207 >> 24) & 255);
$t208 = C542::f542($l1, $l7, ($l3 + 128) & 0xFFFFFFFF, 1, $l6, 5, 0, ($l3 + 216) & 0xFFFFFFFF);
$l6 = $t208;
$t209 = $l4 & 1;
if ($t209) { break 3; }
$l8 = 1;
break 4;
} while (false);
$l14 = ($l1 + 312) & 0xFFFFFFFF;
__copy($__astroPHP_M, ($l3 + 128) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF, 80);
$t210 = $l3 + 196; if ($t210 < 0 || $t210 + 4 > $__astroPHP_N) __oob($t210);
$l13 = unpack('V', $__astroPHP_M, $t210)[1];
$t211 = $l3 + 192; if ($t211 < 0 || $t211 + 4 > $__astroPHP_N) __oob($t211);
$l15 = unpack('V', $__astroPHP_M, $t211)[1];
$t212 = $l3 + 204; if ($t212 < 0 || $t212 + 4 > $__astroPHP_N) __oob($t212);
$l8 = unpack('V', $__astroPHP_M, $t212)[1];
$t213 = $l3 + 200; if ($t213 < 0 || $t213 + 4 > $__astroPHP_N) __oob($t213);
$l6 = unpack('V', $__astroPHP_M, $t213)[1];
$t214 = $l3 + 176; if ($t214 < 0 || $t214 + 8 > $__astroPHP_N) __oob($t214);
$l16 = unpack('P', $__astroPHP_M, $t214)[1];
$t215 = $l3 + 184; if ($t215 < 0 || $t215 + 8 > $__astroPHP_N) __oob($t215);
$l17 = unpack('P', $__astroPHP_M, $t215)[1];
C207::f207($l1, ($l3 + 128) & 0xFFFFFFFF);
$t216 = $l1 + 296; $t217 = $l17; if ($t216 < 0 || $t216 + 8 > $__astroPHP_N) __oob($t216);
__st64($__astroPHP_M, $t216, $t217);
$t218 = $l1 + 288; $t219 = $l16; if ($t218 < 0 || $t218 + 8 > $__astroPHP_N) __oob($t218);
__st64($__astroPHP_M, $t218, $t219);
$t220 = $l1 + 548; $t221 = $l6; if ($t220 < 0 || $t220 + 4 > $__astroPHP_N) __oob($t220);
$__astroPHP_M[$t220] = chr($t221 & 255); $__astroPHP_M[$t220 + 1] = chr(($t221 >> 8) & 255); $__astroPHP_M[$t220 + 2] = chr(($t221 >> 16) & 255); $__astroPHP_M[$t220 + 3] = chr(($t221 >> 24) & 255);
do {
$t222 = $l1 + 328; if ($t222 < 0 || $t222 + 4 > $__astroPHP_N) __oob($t222);
$l9 = unpack('V', $__astroPHP_M, $t222)[1];
$t223 = ($l9 < $l8);
if ($t223) { break 1; }
$t224 = $l1 + 328; $t225 = $l8; if ($t224 < 0 || $t224 + 4 > $__astroPHP_N) __oob($t224);
$__astroPHP_M[$t224] = chr($t225 & 255); $__astroPHP_M[$t224 + 1] = chr(($t225 >> 8) & 255); $__astroPHP_M[$t224 + 2] = chr(($t225 >> 16) & 255); $__astroPHP_M[$t224 + 3] = chr(($t225 >> 24) & 255);
$t226 = ($l9 === $l8);
if ($t226) { break 1; }
$t227 = $l1 + 324; if ($t227 < 0 || $t227 + 4 > $__astroPHP_N) __oob($t227);
$l6 = ((unpack('V', $__astroPHP_M, $t227)[1]) + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l8 = ($l9 - $l8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l6;
C208::f208($l6);
$l6 = ($l6 + 4) & 0xFFFFFFFF;
$l9 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l8 = $l9;
$t228 = $l9;
if ($t228) { continue 1; }
break;
}
} while (false);
do {
$t229 = $l14; if ($t229 < 0 || $t229 + 4 > $__astroPHP_N) __oob($t229);
$t230 = ((unpack('V', $__astroPHP_M, $t229)[1]) === 0);
if ($t230) { break 1; }
C208::f208($l14);
} while (false);
$t231 = $l1 + 316; $t232 = $l13; if ($t231 < 0 || $t231 + 4 > $__astroPHP_N) __oob($t231);
$__astroPHP_M[$t231] = chr($t232 & 255); $__astroPHP_M[$t231 + 1] = chr(($t232 >> 8) & 255); $__astroPHP_M[$t231 + 2] = chr(($t232 >> 16) & 255); $__astroPHP_M[$t231 + 3] = chr(($t232 >> 24) & 255);
$t233 = $l1 + 312; $t234 = $l15; if ($t233 < 0 || $t233 + 4 > $__astroPHP_N) __oob($t233);
$__astroPHP_M[$t233] = chr($t234 & 255); $__astroPHP_M[$t233 + 1] = chr(($t234 >> 8) & 255); $__astroPHP_M[$t233 + 2] = chr(($t234 >> 16) & 255); $__astroPHP_M[$t233 + 3] = chr(($t234 >> 24) & 255);
} while (false);
$l6 = $l10 ^ 1;
$t235 = $l1 + 296; if ($t235 < 0 || $t235 + 1 > $__astroPHP_N) __oob($t235);
$l8 = ord($__astroPHP_M[$t235]);
$t236 = ($l8 === 9);
if ($t236) { break 3; }
C1615::f1615(($l3 + 32) & 0xFFFFFFFF, $l2);
do {
$t237 = $l3 + 36; if ($t237 < 0 || $t237 + 4 > $__astroPHP_N) __oob($t237);
$l2 = unpack('V', $__astroPHP_M, $t237)[1];
$t238 = ($l2 === 0);
if ($t238) { break 1; }
$l13 = ($l1 + 320) & 0xFFFFFFFF;
$l2 = __mul32($l2, 20);
$t239 = $l3 + 32; if ($t239 < 0 || $t239 + 4 > $__astroPHP_N) __oob($t239);
$l9 = unpack('V', $__astroPHP_M, $t239)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l2;
$l9 = $l9;
$t240 = $l9; if ($t240 < 0 || $t240 + 4 > $__astroPHP_N) __oob($t240);
$t241 = (($l9 + 4) & 0xFFFFFFFF); if ($t241 < 0 || $t241 + 4 > $__astroPHP_N) __oob($t241);
$t242 = C646::f646(unpack('V', $__astroPHP_M, $t240)[1], unpack('V', $__astroPHP_M, $t241)[1]);
$l14 = $t242;
do {
$t243 = $l1 + 328; if ($t243 < 0 || $t243 + 4 > $__astroPHP_N) __oob($t243);
$l2 = unpack('V', $__astroPHP_M, $t243)[1];
$t244 = $l1 + 320; if ($t244 < 0 || $t244 + 4 > $__astroPHP_N) __oob($t244);
$t245 = ($l2 !== (unpack('V', $__astroPHP_M, $t244)[1]));
if ($t245) { break 1; }
C201::f201($l13);
} while (false);
$t246 = $l1 + 324; if ($t246 < 0 || $t246 + 4 > $__astroPHP_N) __oob($t246);
$t247 = (((unpack('V', $__astroPHP_M, $t246)[1]) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t248 = $l14; if ($t247 < 0 || $t247 + 4 > $__astroPHP_N) __oob($t247);
$__astroPHP_M[$t247] = chr($t248 & 255); $__astroPHP_M[$t247 + 1] = chr(($t248 >> 8) & 255); $__astroPHP_M[$t247 + 2] = chr(($t248 >> 16) & 255); $__astroPHP_M[$t247 + 3] = chr(($t248 >> 24) & 255);
$t249 = $l1 + 328; $t250 = ($l2 + 1) & 0xFFFFFFFF; if ($t249 < 0 || $t249 + 4 > $__astroPHP_N) __oob($t249);
$__astroPHP_M[$t249] = chr($t250 & 255); $__astroPHP_M[$t249 + 1] = chr(($t250 >> 8) & 255); $__astroPHP_M[$t249 + 2] = chr(($t250 >> 16) & 255); $__astroPHP_M[$t249 + 3] = chr(($t250 >> 24) & 255);
$l5 = ($l5 + 4294967276) & 0xFFFFFFFF;
$l2 = $l5;
$l9 = ($l9 + 20) & 0xFFFFFFFF;
$t251 = $l5;
if ($t251) { continue 1; }
break;
}
} while (false);
$t252 = ($l8 === 22);
if ($t252) { break 4; }
C177::f177(($l3 + 24) & 0xFFFFFFFF, $l1, 1);
$t253 = $l3 + 28; if ($t253 < 0 || $t253 + 4 > $__astroPHP_N) __oob($t253);
$l9 = unpack('V', $__astroPHP_M, $t253)[1];
$t254 = $l3 + 24; if ($t254 < 0 || $t254 + 1 > $__astroPHP_N) __oob($t254);
$l5 = ord($__astroPHP_M[$t254]);
C480::f480($l1);
$t255 = ($l10 === 0);
if ($t255) { break 5; }
break 12;
} while (false);
$t256 = $l6 + 68; $t257 = 1; if ($t256 < 0 || $t256 + 1 > $__astroPHP_N) __oob($t256);
$__astroPHP_M[$t256] = chr($t257 & 255);
$l8 = 1;
} while (false);
$l6 = $l6;
$l2 = 64;
break 7;
} while (false);
$t258 = $l3 + 144; $t259 = 0; if ($t258 < 0 || $t258 + 2 > $__astroPHP_N) __oob($t258);
$__astroPHP_M[$t258] = chr($t259 & 255); $__astroPHP_M[$t258 + 1] = chr(($t259 >> 8) & 255);
$t260 = $l3 + 128; $t261 = 0; if ($t260 < 0 || $t260 + 4 > $__astroPHP_N) __oob($t260);
$__astroPHP_M[$t260] = chr($t261 & 255); $__astroPHP_M[$t260 + 1] = chr(($t261 >> 8) & 255); $__astroPHP_M[$t260 + 2] = chr(($t261 >> 16) & 255); $__astroPHP_M[$t260 + 3] = chr(($t261 >> 24) & 255);
$t262 = $l2 + 8; if ($t262 < 0 || $t262 + 8 > $__astroPHP_N) __oob($t262);
$t263 = $l3 + 224; $t264 = unpack('P', $__astroPHP_M, $t262)[1]; if ($t263 < 0 || $t263 + 8 > $__astroPHP_N) __oob($t263);
__st64($__astroPHP_M, $t263, $t264);
$t265 = $l2; if ($t265 < 0 || $t265 + 8 > $__astroPHP_N) __oob($t265);
$t266 = $l3 + 216; $t267 = unpack('P', $__astroPHP_M, $t265)[1]; if ($t266 < 0 || $t266 + 8 > $__astroPHP_N) __oob($t266);
__st64($__astroPHP_M, $t266, $t267);
$l8 = $l6;
$t268 = C544::f544($l1, $l5, 0, ($l3 + 128) & 0xFFFFFFFF, ($l3 + 216) & 0xFFFFFFFF);
$l6 = $t268;
$l2 = 65;
break 6;
} while (false);
do {
$t269 = $l1 + 296; if ($t269 < 0 || $t269 + 1 > $__astroPHP_N) __oob($t269);
$t270 = ((ord($__astroPHP_M[$t269])) === 22);
if ($t270) { break 1; }
C149::f149($l1, 22);
} while (false);
do {
$t271 = $l1 + 298; if ($t271 < 0 || $t271 + 1 > $__astroPHP_N) __oob($t271);
$t272 = ((ord($__astroPHP_M[$t271])) !== 1);
if ($t272) { break 1; }
$t273 = $l1 + 288; if ($t273 < 0 || $t273 + 8 > $__astroPHP_N) __oob($t273);
$l16 = unpack('P', $__astroPHP_M, $t273)[1];
C150::f150($l1, ($l16 & 0xFFFFFFFF), ((__shru64($l16, 32)) & 0xFFFFFFFF));
} while (false);
$t274 = $l1 + 292; if ($t274 < 0 || $t274 + 4 > $__astroPHP_N) __oob($t274);
$t275 = $l1 + 548; $t276 = unpack('V', $__astroPHP_M, $t274)[1]; if ($t275 < 0 || $t275 + 4 > $__astroPHP_N) __oob($t275);
$__astroPHP_M[$t275] = chr($t276 & 255); $__astroPHP_M[$t275 + 1] = chr(($t276 >> 8) & 255); $__astroPHP_M[$t275 + 2] = chr(($t276 >> 16) & 255); $__astroPHP_M[$t275 + 3] = chr(($t276 >> 24) & 255);
C151::f151(($l3 + 128) & 0xFFFFFFFF, $l1);
$t277 = $l3 + 128; if ($t277 < 0 || $t277 + 8 > $__astroPHP_N) __oob($t277);
$l16 = unpack('P', $__astroPHP_M, $t277)[1];
$t278 = $l3 + 136; if ($t278 < 0 || $t278 + 8 > $__astroPHP_N) __oob($t278);
$l17 = unpack('P', $__astroPHP_M, $t278)[1];
$t279 = $l1 + 296; $t280 = $l17; if ($t279 < 0 || $t279 + 8 > $__astroPHP_N) __oob($t279);
__st64($__astroPHP_M, $t279, $t280);
$t281 = $l1 + 288; $t282 = $l16; if ($t281 < 0 || $t281 + 8 > $__astroPHP_N) __oob($t281);
__st64($__astroPHP_M, $t281, $t282);
do {
$l2 = (($l17 & 0xFFFFFFFF)) & 255;
$t283 = ($l2 !== 143);
if ($t283) { break 1; }
$t284 = $l1 + 548; $t285 = __shru64($l16, 32); if ($t284 < 0 || $t284 + 4 > $__astroPHP_N) __oob($t284);
$__astroPHP_M[$t284] = chr($t285 & 255); $__astroPHP_M[$t284 + 1] = chr(($t285 >> 8) & 255); $__astroPHP_M[$t284 + 2] = chr(($t285 >> 16) & 255); $__astroPHP_M[$t284 + 3] = chr(($t285 >> 24) & 255);
C151::f151(($l3 + 128) & 0xFFFFFFFF, $l1);
$t286 = $l3 + 128; if ($t286 < 0 || $t286 + 8 > $__astroPHP_N) __oob($t286);
$l16 = unpack('P', $__astroPHP_M, $t286)[1];
$t287 = $l3 + 136; if ($t287 < 0 || $t287 + 8 > $__astroPHP_N) __oob($t287);
$t288 = $l1 + 296; $t289 = unpack('P', $__astroPHP_M, $t287)[1]; if ($t288 < 0 || $t288 + 8 > $__astroPHP_N) __oob($t288);
__st64($__astroPHP_M, $t288, $t289);
$t290 = $l1 + 288; $t291 = $l16; if ($t290 < 0 || $t290 + 8 > $__astroPHP_N) __oob($t290);
__st64($__astroPHP_M, $t290, $t291);
} while (false);
$l2 = (int)(($l2 === 143));
C541::f541(($l3 + 128) & 0xFFFFFFFF, $l1, 5, 0, $l2);
$t292 = $l3 + 232; $t293 = 0; if ($t292 < 0 || $t292 + 2 > $__astroPHP_N) __oob($t292);
$__astroPHP_M[$t292] = chr($t293 & 255); $__astroPHP_M[$t292 + 1] = chr(($t293 >> 8) & 255);
$t294 = $l3 + 216; $t295 = 0; if ($t294 < 0 || $t294 + 4 > $__astroPHP_N) __oob($t294);
$__astroPHP_M[$t294] = chr($t295 & 255); $__astroPHP_M[$t294 + 1] = chr(($t295 >> 8) & 255); $__astroPHP_M[$t294 + 2] = chr(($t295 >> 16) & 255); $__astroPHP_M[$t294 + 3] = chr(($t295 >> 24) & 255);
$t296 = C542::f542($l1, $l7, ($l3 + 128) & 0xFFFFFFFF, 0, $l2, 5, 0, ($l3 + 216) & 0xFFFFFFFF);
$l2 = $t296;
$t297 = $l4 & 1;
if ($t297) { break 2; }
break 4;
} while (false);
do {
$t298 = $l3 + 64; if ($t298 < 0 || $t298 + 4 > $__astroPHP_N) __oob($t298);
$t299 = (__s32((unpack('V', $__astroPHP_M, $t298)[1])) < __s32(2147483650));
if ($t299) { break 1; }
do {
$t300 = $l3 + 72; if ($t300 < 0 || $t300 + 4 > $__astroPHP_N) __oob($t300);
$l2 = unpack('V', $__astroPHP_M, $t300)[1];
$t301 = ($l2 === 0);
if ($t301) { break 1; }
$t302 = $l3 + 68; if ($t302 < 0 || $t302 + 4 > $__astroPHP_N) __oob($t302);
$l6 = unpack('V', $__astroPHP_M, $t302)[1];
$l2 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l6;
C208::f208($l6);
$l6 = ($l6 + 4) & 0xFFFFFFFF;
$l8 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l2 = $l8;
$t303 = $l8;
if ($t303) { continue 1; }
break;
}
} while (false);
C112::f112($l12, 4, 4);
} while (false);
$t304 = $l3 + 112; if ($t304 < 0 || $t304 + 4 > $__astroPHP_N) __oob($t304);
$t305 = ((unpack('V', $__astroPHP_M, $t304)[1]) === 0);
if ($t305) { break 7; }
C208::f208($l11);
break 7;
} while (false);
$t306 = $l2 + 68; $t307 = 1; if ($t306 < 0 || $t306 + 1 > $__astroPHP_N) __oob($t306);
$__astroPHP_M[$t306] = chr($t307 & 255);
break 2;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = $l6;
$l6 = $l2;
$l2 = 64;
} while (false);
$l6 = $l6;
$l10 = $l6;
$l9 = $l2;
$l1 = $l9;
$l2 = $l6;
$l6 = $l9;
$t308 = ($l8 === 0);
if ($t308) { break 2; }
} while (false);
$l9 = $l1;
$l10 = $l10;
do {
$t309 = $l3 + 64; if ($t309 < 0 || $t309 + 4 > $__astroPHP_N) __oob($t309);
$t310 = (__s32((unpack('V', $__astroPHP_M, $t309)[1])) < __s32(2147483650));
if ($t310) { break 1; }
do {
$t311 = $l3 + 72; if ($t311 < 0 || $t311 + 4 > $__astroPHP_N) __oob($t311);
$l2 = unpack('V', $__astroPHP_M, $t311)[1];
$t312 = ($l2 === 0);
if ($t312) { break 1; }
$t313 = $l3 + 68; if ($t313 < 0 || $t313 + 4 > $__astroPHP_N) __oob($t313);
$l6 = unpack('V', $__astroPHP_M, $t313)[1];
$l2 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l6;
C208::f208($l6);
$l6 = ($l6 + 4) & 0xFFFFFFFF;
$l8 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l2 = $l8;
$t314 = $l8;
if ($t314) { continue 1; }
break;
}
} while (false);
C112::f112($l12, 4, 4);
} while (false);
do {
$t315 = $l3 + 112; if ($t315 < 0 || $t315 + 4 > $__astroPHP_N) __oob($t315);
$t316 = ((unpack('V', $__astroPHP_M, $t315)[1]) === 0);
if ($t316) { break 1; }
C208::f208($l11);
} while (false);
$l2 = $l10;
$l6 = $l9;
} while (false);
$l6 = $l6;
$l2 = $l2;
break 2;
} while (false);
$l6 = $l5;
$l2 = $l9;
} while (false);
$t317 = $l0; $t318 = $l6; if ($t317 < 0 || $t317 + 1 > $__astroPHP_N) __oob($t317);
$__astroPHP_M[$t317] = chr($t318 & 255);
$t319 = $l0 + 4; $t320 = $l2; if ($t319 < 0 || $t319 + 4 > $__astroPHP_N) __oob($t319);
$__astroPHP_M[$t319] = chr($t320 & 255); $__astroPHP_M[$t319 + 1] = chr(($t320 >> 8) & 255); $__astroPHP_M[$t319 + 2] = chr(($t320 >> 16) & 255); $__astroPHP_M[$t319 + 3] = chr(($t320 >> 24) & 255);
$__astroPHP_G0 = ($l3 + 240) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
