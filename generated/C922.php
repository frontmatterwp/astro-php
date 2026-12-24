<?php
namespace AstroPHP\Internal\Generated;
final class C922 {
public static function f922($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 128) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l3 + 104; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 96; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l3 + 108; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t7 = $l1 + 288; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$l12 = unpack('P', $__astroPHP_M, $t7)[1];
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t8 = $l1 + 296; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l4 = ((unpack('P', $__astroPHP_M, $t8)[1]) & 0xFFFFFFFF);
$l5 = $l4 & 255;
$t9 = ($l5 + 4294967189) & 0xFFFFFFFF;
if ($t9 === 0) { break 3; } elseif ($t9 === 1) { break 2; } elseif ($t9 === 2) { break 9; } elseif ($t9 === 3) { break 2; } elseif ($t9 === 4) { break 2; } elseif ($t9 === 5) { break 2; } elseif ($t9 === 6) { break 2; } elseif ($t9 === 7) { break 2; } elseif ($t9 === 8) { break 2; } elseif ($t9 === 9) { break 2; } elseif ($t9 === 10) { break 2; } elseif ($t9 === 11) { break 2; } elseif ($t9 === 12) { break 2; } elseif ($t9 === 13) { break 2; } elseif ($t9 === 14) { break 2; } elseif ($t9 === 15) { break 2; } elseif ($t9 === 16) { break 2; } elseif ($t9 === 17) { break 2; } elseif ($t9 === 18) { break 2; } elseif ($t9 === 19) { break 2; } elseif ($t9 === 20) { break 2; } elseif ($t9 === 21) { break 2; } elseif ($t9 === 22) { break 2; } elseif ($t9 === 23) { break 2; } elseif ($t9 === 24) { break 2; } elseif ($t9 === 25) { break 4; } else { break 1; }
} while (false);
$t10 = ($l5 === 167);
if ($t10) { break 7; }
$t11 = ($l5 === 0);
if ($t11) { break 3; }
} while (false);
$t12 = $l1 + 56; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l1 + 48; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l1 + 64; $t15 = ((unpack('V', $__astroPHP_M, $t12)[1]) - (unpack('V', $__astroPHP_M, $t13)[1])) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = C461::f461($l1);
$l6 = $t16;
$t17 = $l1 + 208; $t18 = $l6; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255);
$t19 = $l1 + 72; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$l12 = ((unpack('P', $__astroPHP_M, $t19)[1]) & -256) | ($l6 & 255);
$t20 = $l1 + 72; $t21 = $l12; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$t22 = $l1 + 56; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = $l1 + 48; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = $l1 + 64; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$l13 = unpack('P', $__astroPHP_M, $t24)[1];
$l14 = (((((unpack('V', $__astroPHP_M, $t22)[1]) - (unpack('V', $__astroPHP_M, $t23)[1])) & 0xFFFFFFFF)) << (32 & 63)) | ($l13 & 4294967295);
$t25 = $l1 + 64; $t26 = $l14; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
do {
$t27 = $l1 + 200; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l4 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = $l1 + 184; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l7 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = ($l4 >= $l7);
if ($t29) { break 1; }
$l8 = ($l13 & 0xFFFFFFFF);
$l4 = ($l4 << (4 & 31)) & 0xFFFFFFFF;
$l5 = ((($l7 << (4 & 31)) & 0xFFFFFFFF) - $l4) & 0xFFFFFFFF;
$t30 = $l1 + 180; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l4 = ((((unpack('V', $__astroPHP_M, $t30)[1]) + $l4) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
$t31 = $l4; $t32 = $l8; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = (($l4 + 5) & 0xFFFFFFFF); $t34 = 0; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255);
$l9 = ($l5 + 4294967280) & 0xFFFFFFFF;
$l5 = $l9;
$l4 = ($l4 + 16) & 0xFFFFFFFF;
$t35 = $l9;
if ($t35) { continue 1; }
break;
}
$t36 = $l1 + 200; $t37 = $l7; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
} while (false);
$t38 = $l1 + 288; $t39 = $l14; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
$t40 = $l1 + 72; $t41 = 0; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
__st64($__astroPHP_M, $t40, $t41);
$t42 = $l1 + 64; $t43 = 0; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
$t44 = $l1 + 204; $t45 = 0; if ($t44 < 0 || $t44 + 2 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255);
$t46 = $l1 + 296; $t47 = $l12; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
__st64($__astroPHP_M, $t46, $t47);
$t48 = $l6 & 255;
if ($t48) { continue 8; }
break 2;
} while (false);
$l5 = ($l12 & 0xFFFFFFFF);
do {
$t49 = (((($l4 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t49) { break 1; }
$t50 = $l1 + 298; if ($t50 < 0 || $t50 + 1 > $__astroPHP_N) __oob($t50);
$t51 = (((ord($__astroPHP_M[$t50])) & 1) === 0);
if ($t51) { break 1; }
C150::f150($l1, $l5, ((__shru64($l12, 32)) & 0xFFFFFFFF));
} while (false);
$t52 = $l1 + 292; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = $l1 + 548; $t54 = unpack('V', $__astroPHP_M, $t52)[1]; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
C151::f151(($l3 + 112) & 0xFFFFFFFF, $l1);
$t55 = $l3 + 112; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
$l12 = unpack('P', $__astroPHP_M, $t55)[1];
$t56 = $l3 + 120; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
$l14 = unpack('P', $__astroPHP_M, $t56)[1];
$t57 = $l1 + 296; $t58 = $l14; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
__st64($__astroPHP_M, $t57, $t58);
$t59 = $l1 + 288; $t60 = $l12; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
__st64($__astroPHP_M, $t59, $t60);
$l4 = ($l14 & 0xFFFFFFFF);
$l9 = $l4 & 255;
$t61 = ($l9 === 130);
if ($t61) { break 4; }
$t62 = (((($l4 + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t62) { break 3; }
$t63 = ($l9 === 96);
if ($t63) { break 2; }
C138::f138($l1);
} while (false);
C452::f452($l1, 132);
C1615::f1615(($l3 + 56) & 0xFFFFFFFF, ($l3 + 96) & 0xFFFFFFFF);
do {
$t64 = $l3 + 60; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l4 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = ($l4 === 0);
if ($t65) { break 1; }
$t66 = $l3 + 56; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l5 = ((unpack('V', $__astroPHP_M, $t66)[1]) + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l4 = ($l5 + 4294967288) & 0xFFFFFFFF;
$t67 = ($l4 === 0);
if ($t67) { break 1; }
$t68 = $l4; if ($t68 < 0 || $t68 + 1 > $__astroPHP_N) __oob($t68);
$t69 = ord($__astroPHP_M[$t68]);
if ($t69) { break 1; }
$t70 = (($l5 + 4294967292) & 0xFFFFFFFF); if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l4 = unpack('V', $__astroPHP_M, $t70)[1];
$t71 = $l4 + 8; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l5 = unpack('V', $__astroPHP_M, $t71)[1];
$t72 = $l4 + 12; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l9 = ($l5 + (unpack('V', $__astroPHP_M, $t72)[1])) & 0xFFFFFFFF;
$l4 = $l5;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
$l5 = ($l4 + ((int)(($l4 !== $l9)))) & 0xFFFFFFFF;
do {
do {
$t73 = ($l4 !== $l9);
if ($t73) { break 1; }
$l4 = $l5;
$l5 = 4294967295;
break 2;
} while (false);
do {
$t74 = $l4; if ($t74 < 0 || $t74 + 1 > $__astroPHP_N) __oob($t74);
$l8 = __s8_32(ord($__astroPHP_M[$t74]));
$t75 = (__s32($l8) <= __s32(4294967295));
if ($t75) { break 1; }
$l4 = $l5;
$l5 = $l8 & 255;
break 2;
} while (false);
$t76 = $l5; if ($t76 < 0 || $t76 + 1 > $__astroPHP_N) __oob($t76);
$l6 = (ord($__astroPHP_M[$t76])) & 63;
$l7 = $l8 & 31;
do {
$t77 = ($l8 > 4294967263);
if ($t77) { break 1; }
$l4 = ($l5 + 1) & 0xFFFFFFFF;
$l5 = (($l7 << (6 & 31)) & 0xFFFFFFFF) | $l6;
break 2;
} while (false);
$t78 = $l5 + 1; if ($t78 < 0 || $t78 + 1 > $__astroPHP_N) __oob($t78);
$l6 = (($l6 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t78])) & 63);
do {
$t79 = ($l8 >= 4294967280);
if ($t79) { break 1; }
$l4 = ($l5 + 2) & 0xFFFFFFFF;
$l5 = $l6 | (($l7 << (12 & 31)) & 0xFFFFFFFF);
break 2;
} while (false);
$l4 = ($l5 + 3) & 0xFFFFFFFF;
$t80 = $l5 + 2; if ($t80 < 0 || $t80 + 1 > $__astroPHP_N) __oob($t80);
$l5 = ((($l6 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t80])) & 63)) | ((($l7 << (18 & 31)) & 0xFFFFFFFF) & 1835008);
} while (false);
$l4 = $l4;
do {
$t81 = ($l5 + 1) & 0xFFFFFFFF;
if ($t81 === 0) { break 1; } elseif ($t81 === 1) { break 3; } elseif ($t81 === 2) { break 3; } elseif ($t81 === 3) { break 3; } elseif ($t81 === 4) { break 3; } elseif ($t81 === 5) { break 3; } elseif ($t81 === 6) { break 3; } elseif ($t81 === 7) { break 3; } elseif ($t81 === 8) { break 3; } elseif ($t81 === 9) { break 3; } elseif ($t81 === 10) { continue 2; } elseif ($t81 === 11) { continue 2; } elseif ($t81 === 12) { break 3; } elseif ($t81 === 13) { continue 2; } elseif ($t81 === 14) { continue 2; } elseif ($t81 === 15) { break 3; } elseif ($t81 === 16) { break 3; } elseif ($t81 === 17) { break 3; } elseif ($t81 === 18) { break 3; } elseif ($t81 === 19) { break 3; } elseif ($t81 === 20) { break 3; } elseif ($t81 === 21) { break 3; } elseif ($t81 === 22) { break 3; } elseif ($t81 === 23) { break 3; } elseif ($t81 === 24) { break 3; } elseif ($t81 === 25) { break 3; } elseif ($t81 === 26) { break 3; } elseif ($t81 === 27) { break 3; } elseif ($t81 === 28) { break 3; } elseif ($t81 === 29) { break 3; } elseif ($t81 === 30) { break 3; } elseif ($t81 === 31) { break 3; } elseif ($t81 === 32) { break 3; } elseif ($t81 === 33) { continue 2; } else { break 3; }
} while (false);
break;
}
$t82 = $l3 + 100; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l4 = unpack('V', $__astroPHP_M, $t82)[1];
$t83 = ($l4 === 0);
if ($t83) { break 1; }
$t84 = $l3 + 100; $t85 = ($l4 + 4294967295) & 0xFFFFFFFF; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255); $__astroPHP_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroPHP_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroPHP_M[$t84 + 3] = chr(($t85 >> 24) & 255);
} while (false);
do {
do {
do {
do {
do {
do {
$t86 = $l3 + 100; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$t87 = ((unpack('V', $__astroPHP_M, $t86)[1]) !== 1);
if ($t87) { break 1; }
$t88 = $l3 + 100; $t89 = 0; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l3 + 96; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$l9 = unpack('V', $__astroPHP_M, $t90)[1];
$t91 = $l9 + 4; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$l8 = unpack('V', $__astroPHP_M, $t91)[1];
$l4 = $l8;
$l5 = 32;
do {
$t92 = $l9; if ($t92 < 0 || $t92 + 1 > $__astroPHP_N) __oob($t92);
$l9 = ord($__astroPHP_M[$t92]);
$t93 = ($l9 + 4294967295) & 0xFFFFFFFF;
if ($t93 === 0) { break 7; } elseif ($t93 === 1) { break 3; } else { break 1; }
} while (false);
do {
$t94 = $l3 + 100; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$t95 = $l3 + 104; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$l4 = unpack('V', $__astroPHP_M, $t95)[1];
$t96 = ((unpack('V', $__astroPHP_M, $t94)[1]) !== $l4);
if ($t96) { break 1; }
$t97 = C153::f153(($l3 + 96) & 0xFFFFFFFF, $l4, 1);
$l4 = $t97 & 255;
$t98 = ($l4 !== 2);
if ($t98) { break 6; }
} while (false);
$t99 = $l3 + 96; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$t100 = $l3 + 100; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$l4 = unpack('V', $__astroPHP_M, $t100)[1];
$l5 = ((unpack('V', $__astroPHP_M, $t99)[1]) + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t101 = $l5 + 4; $t102 = $l8; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255); $__astroPHP_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroPHP_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroPHP_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l5; $t104 = $l9; if ($t103 < 0 || $t103 + 1 > $__astroPHP_N) __oob($t103);
$__astroPHP_M[$t103] = chr($t104 & 255);
$t105 = $l3 + 100; $t106 = ($l4 + 1) & 0xFFFFFFFF; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$__astroPHP_M[$t105] = chr($t106 & 255); $__astroPHP_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroPHP_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroPHP_M[$t105 + 3] = chr(($t106 >> 24) & 255);
} while (false);
C1615::f1615(($l3 + 48) & 0xFFFFFFFF, ($l3 + 96) & 0xFFFFFFFF);
$t107 = $l3 + 52; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$l5 = unpack('V', $__astroPHP_M, $t107)[1];
$t108 = $l3 + 48; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$l4 = unpack('V', $__astroPHP_M, $t108)[1];
C1615::f1615(($l3 + 40) & 0xFFFFFFFF, ($l3 + 96) & 0xFFFFFFFF);
do {
$t109 = ($l5 === 0);
if ($t109) { break 1; }
$t110 = ($l4 === 0);
if ($t110) { break 1; }
$t111 = $l3 + 44; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$l5 = unpack('V', $__astroPHP_M, $t111)[1];
$t112 = ($l5 === 0);
if ($t112) { break 1; }
$t113 = $l3 + 40; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$l5 = ((((unpack('V', $__astroPHP_M, $t113)[1]) + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$t114 = $l5;
if ($t114) { break 3; }
} while (false);
C1743::f1743(($l3 + 16) & 0xFFFFFFFF, ($l2 + 1) & 0xFFFFFFFF);
$t115 = $l3 + 16; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$l4 = unpack('V', $__astroPHP_M, $t115)[1];
$t116 = $l3 + 20; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$l5 = unpack('V', $__astroPHP_M, $t116)[1];
break 3;
} while (false);
$l4 = $l8;
$l5 = 33;
break 4;
} while (false);
C1504::f1504(($l3 + 32) & 0xFFFFFFFF, $l4);
$t117 = $l3 + 32; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$l4 = unpack('V', $__astroPHP_M, $t117)[1];
C1504::f1504(($l3 + 24) & 0xFFFFFFFF, $l5);
$l4 = $l4;
$t118 = $l3 + 28; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$l5 = unpack('V', $__astroPHP_M, $t118)[1];
} while (false);
$l9 = $l4;
C1743::f1743(($l3 + 8) & 0xFFFFFFFF, $l9);
$t119 = $l3 + 12; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$l8 = unpack('V', $__astroPHP_M, $t119)[1];
$t120 = $l3 + 8; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$l6 = unpack('V', $__astroPHP_M, $t120)[1];
$l7 = $l5;
C1743::f1743($l3, $l7);
$t121 = $l1 + 544; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$l4 = unpack('V', $__astroPHP_M, $t121)[1];
$t122 = $l3 + 4; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$l10 = unpack('V', $__astroPHP_M, $t122)[1];
$t123 = $l3; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$l11 = unpack('V', $__astroPHP_M, $t123)[1];
$t124 = $l3 + 104; if ($t124 < 0 || $t124 + 8 > $__astroPHP_N) __oob($t124);
$t125 = $l3 + 120; $t126 = unpack('P', $__astroPHP_M, $t124)[1]; if ($t125 < 0 || $t125 + 8 > $__astroPHP_N) __oob($t125);
__st64($__astroPHP_M, $t125, $t126);
$t127 = $l3 + 96; if ($t127 < 0 || $t127 + 8 > $__astroPHP_N) __oob($t127);
$t128 = $l3 + 112; $t129 = unpack('P', $__astroPHP_M, $t127)[1]; if ($t128 < 0 || $t128 + 8 > $__astroPHP_N) __oob($t128);
__st64($__astroPHP_M, $t128, $t129);
do {
do {
$t130 = $l4 + 8; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$l5 = unpack('V', $__astroPHP_M, $t130)[1];
$t131 = $l5 + 16; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$l2 = unpack('V', $__astroPHP_M, $t131)[1];
$t132 = ($l2 >= 52);
if ($t132) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l2 = (($l2 + 4294967244) & 0xFFFFFFFF) & 4294967292;
$t133 = $l5; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$t134 = ($l2 < (unpack('V', $__astroPHP_M, $t133)[1]));
if ($t134) { break 1; }
$t135 = $l5 + 16; $t136 = $l2; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$__astroPHP_M[$t135] = chr($t136 & 255); $__astroPHP_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroPHP_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroPHP_M[$t135 + 3] = chr(($t136 >> 24) & 255);
$l1 = $l2;
} while (false);
$l5 = $l1;
$l1 = $l5;
do {
$t137 = $l5;
if ($t137) { break 1; }
$t138 = C1786::f1786($l4, 4, 52);
$l1 = $t138;
} while (false);
$l1 = $l1;
$t139 = ($l1 === 0);
if ($t139) { break 9; }
$t140 = $l1 + 4; $t141 = $l7; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$__astroPHP_M[$t140] = chr($t141 & 255); $__astroPHP_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroPHP_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroPHP_M[$t140 + 3] = chr(($t141 >> 24) & 255);
$t142 = $l1; $t143 = $l9; if ($t142 < 0 || $t142 + 4 > $__astroPHP_N) __oob($t142);
$__astroPHP_M[$t142] = chr($t143 & 255); $__astroPHP_M[$t142 + 1] = chr(($t143 >> 8) & 255); $__astroPHP_M[$t142 + 2] = chr(($t143 >> 16) & 255); $__astroPHP_M[$t142 + 3] = chr(($t143 >> 24) & 255);
$t144 = $l1 + 12; $t145 = $l8; if ($t144 < 0 || $t144 + 4 > $__astroPHP_N) __oob($t144);
$__astroPHP_M[$t144] = chr($t145 & 255); $__astroPHP_M[$t144 + 1] = chr(($t145 >> 8) & 255); $__astroPHP_M[$t144 + 2] = chr(($t145 >> 16) & 255); $__astroPHP_M[$t144 + 3] = chr(($t145 >> 24) & 255);
$t146 = $l1 + 8; $t147 = $l6; if ($t146 < 0 || $t146 + 4 > $__astroPHP_N) __oob($t146);
$__astroPHP_M[$t146] = chr($t147 & 255); $__astroPHP_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroPHP_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroPHP_M[$t146 + 3] = chr(($t147 >> 24) & 255);
$t148 = $l1 + 16; $t149 = 4294967295; if ($t148 < 0 || $t148 + 4 > $__astroPHP_N) __oob($t148);
$__astroPHP_M[$t148] = chr($t149 & 255); $__astroPHP_M[$t148 + 1] = chr(($t149 >> 8) & 255); $__astroPHP_M[$t148 + 2] = chr(($t149 >> 16) & 255); $__astroPHP_M[$t148 + 3] = chr(($t149 >> 24) & 255);
$t150 = $l1 + 44; $t151 = -1; if ($t150 < 0 || $t150 + 8 > $__astroPHP_N) __oob($t150);
__st64($__astroPHP_M, $t150, $t151);
$t152 = $l1 + 40; $t153 = $l10; if ($t152 < 0 || $t152 + 4 > $__astroPHP_N) __oob($t152);
$__astroPHP_M[$t152] = chr($t153 & 255); $__astroPHP_M[$t152 + 1] = chr(($t153 >> 8) & 255); $__astroPHP_M[$t152 + 2] = chr(($t153 >> 16) & 255); $__astroPHP_M[$t152 + 3] = chr(($t153 >> 24) & 255);
$t154 = $l1 + 36; $t155 = $l11; if ($t154 < 0 || $t154 + 4 > $__astroPHP_N) __oob($t154);
$__astroPHP_M[$t154] = chr($t155 & 255); $__astroPHP_M[$t154 + 1] = chr(($t155 >> 8) & 255); $__astroPHP_M[$t154 + 2] = chr(($t155 >> 16) & 255); $__astroPHP_M[$t154 + 3] = chr(($t155 >> 24) & 255);
$t156 = $l3 + 112; if ($t156 < 0 || $t156 + 8 > $__astroPHP_N) __oob($t156);
$t157 = $l1 + 20; $t158 = unpack('P', $__astroPHP_M, $t156)[1]; if ($t157 < 0 || $t157 + 8 > $__astroPHP_N) __oob($t157);
__st64($__astroPHP_M, $t157, $t158);
$t159 = $l3 + 120; if ($t159 < 0 || $t159 + 8 > $__astroPHP_N) __oob($t159);
$t160 = $l1 + 28; $t161 = unpack('P', $__astroPHP_M, $t159)[1]; if ($t160 < 0 || $t160 + 8 > $__astroPHP_N) __oob($t160);
__st64($__astroPHP_M, $t160, $t161);
$l4 = $l1;
$l5 = 33;
break 2;
} while (false);
C1790::f1790($l4 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t162 = $l0; $t163 = $l5; if ($t162 < 0 || $t162 + 1 > $__astroPHP_N) __oob($t162);
$__astroPHP_M[$t162] = chr($t163 & 255);
$t164 = $l0 + 4; $t165 = $l4; if ($t164 < 0 || $t164 + 4 > $__astroPHP_N) __oob($t164);
$__astroPHP_M[$t164] = chr($t165 & 255); $__astroPHP_M[$t164 + 1] = chr(($t165 >> 8) & 255); $__astroPHP_M[$t164 + 2] = chr(($t165 >> 16) & 255); $__astroPHP_M[$t164 + 3] = chr(($t165 >> 24) & 255);
$__astroPHP_G0 = ($l3 + 128) & 0xFFFFFFFF;
return;
} while (false);
C916::f916(($l3 + 72) & 0xFFFFFFFF, $l1, $l5);
do {
do {
$t166 = $l3 + 72; if ($t166 < 0 || $t166 + 1 > $__astroPHP_N) __oob($t166);
$l4 = ord($__astroPHP_M[$t166]);
$t167 = ($l4 === 255);
if ($t167) { break 1; }
$t168 = $l3 + 76; if ($t168 < 0 || $t168 + 4 > $__astroPHP_N) __oob($t168);
$l5 = unpack('V', $__astroPHP_M, $t168)[1];
do {
$t169 = $l3 + 100; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
$t170 = $l3 + 104; if ($t170 < 0 || $t170 + 4 > $__astroPHP_N) __oob($t170);
$l9 = unpack('V', $__astroPHP_M, $t170)[1];
$t171 = ((unpack('V', $__astroPHP_M, $t169)[1]) !== $l9);
if ($t171) { break 1; }
$t172 = C153::f153(($l3 + 96) & 0xFFFFFFFF, $l9, 1);
$l9 = $t172 & 255;
$t173 = ($l9 !== 2);
if ($t173) { break 3; }
} while (false);
$t174 = $l3 + 96; if ($t174 < 0 || $t174 + 4 > $__astroPHP_N) __oob($t174);
$t175 = $l3 + 100; if ($t175 < 0 || $t175 + 4 > $__astroPHP_N) __oob($t175);
$l9 = unpack('V', $__astroPHP_M, $t175)[1];
$l8 = ((unpack('V', $__astroPHP_M, $t174)[1]) + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t176 = $l8 + 4; $t177 = $l5; if ($t176 < 0 || $t176 + 4 > $__astroPHP_N) __oob($t176);
$__astroPHP_M[$t176] = chr($t177 & 255); $__astroPHP_M[$t176 + 1] = chr(($t177 >> 8) & 255); $__astroPHP_M[$t176 + 2] = chr(($t177 >> 16) & 255); $__astroPHP_M[$t176 + 3] = chr(($t177 >> 24) & 255);
$t178 = $l8; $t179 = $l4; if ($t178 < 0 || $t178 + 1 > $__astroPHP_N) __oob($t178);
$__astroPHP_M[$t178] = chr($t179 & 255);
$t180 = $l3 + 100; $t181 = ($l9 + 1) & 0xFFFFFFFF; if ($t180 < 0 || $t180 + 4 > $__astroPHP_N) __oob($t180);
$__astroPHP_M[$t180] = chr($t181 & 255); $__astroPHP_M[$t180 + 1] = chr(($t181 >> 8) & 255); $__astroPHP_M[$t180 + 2] = chr(($t181 >> 16) & 255); $__astroPHP_M[$t180 + 3] = chr(($t181 >> 24) & 255);
continue 7;
} while (false);
$t182 = $l1 + 56; if ($t182 < 0 || $t182 + 4 > $__astroPHP_N) __oob($t182);
$t183 = $l1 + 48; if ($t183 < 0 || $t183 + 4 > $__astroPHP_N) __oob($t183);
$t184 = $l1 + 64; $t185 = ((unpack('V', $__astroPHP_M, $t182)[1]) - (unpack('V', $__astroPHP_M, $t183)[1])) & 0xFFFFFFFF; if ($t184 < 0 || $t184 + 4 > $__astroPHP_N) __oob($t184);
$__astroPHP_M[$t184] = chr($t185 & 255); $__astroPHP_M[$t184 + 1] = chr(($t185 >> 8) & 255); $__astroPHP_M[$t184 + 2] = chr(($t185 >> 16) & 255); $__astroPHP_M[$t184 + 3] = chr(($t185 >> 24) & 255);
$t186 = C461::f461($l1);
$l4 = $t186;
$t187 = $l1 + 208; $t188 = $l4; if ($t187 < 0 || $t187 + 1 > $__astroPHP_N) __oob($t187);
$__astroPHP_M[$t187] = chr($t188 & 255);
$t189 = $l1 + 72; if ($t189 < 0 || $t189 + 8 > $__astroPHP_N) __oob($t189);
$l12 = ((unpack('P', $__astroPHP_M, $t189)[1]) & -256) | ($l4 & 255);
$t190 = $l1 + 72; $t191 = $l12; if ($t190 < 0 || $t190 + 8 > $__astroPHP_N) __oob($t190);
__st64($__astroPHP_M, $t190, $t191);
$t192 = $l1 + 56; if ($t192 < 0 || $t192 + 4 > $__astroPHP_N) __oob($t192);
$t193 = $l1 + 48; if ($t193 < 0 || $t193 + 4 > $__astroPHP_N) __oob($t193);
$t194 = $l1 + 64; if ($t194 < 0 || $t194 + 8 > $__astroPHP_N) __oob($t194);
$l13 = unpack('P', $__astroPHP_M, $t194)[1];
$l14 = (((((unpack('V', $__astroPHP_M, $t192)[1]) - (unpack('V', $__astroPHP_M, $t193)[1])) & 0xFFFFFFFF)) << (32 & 63)) | ($l13 & 4294967295);
$t195 = $l1 + 64; $t196 = $l14; if ($t195 < 0 || $t195 + 8 > $__astroPHP_N) __oob($t195);
__st64($__astroPHP_M, $t195, $t196);
do {
$t197 = $l1 + 200; if ($t197 < 0 || $t197 + 4 > $__astroPHP_N) __oob($t197);
$l4 = unpack('V', $__astroPHP_M, $t197)[1];
$t198 = $l1 + 184; if ($t198 < 0 || $t198 + 4 > $__astroPHP_N) __oob($t198);
$l6 = unpack('V', $__astroPHP_M, $t198)[1];
$t199 = ($l4 >= $l6);
if ($t199) { break 1; }
$l8 = ($l13 & 0xFFFFFFFF);
$l4 = ($l4 << (4 & 31)) & 0xFFFFFFFF;
$l5 = ((($l6 << (4 & 31)) & 0xFFFFFFFF) - $l4) & 0xFFFFFFFF;
$t200 = $l1 + 180; if ($t200 < 0 || $t200 + 4 > $__astroPHP_N) __oob($t200);
$l4 = ((((unpack('V', $__astroPHP_M, $t200)[1]) + $l4) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
$t201 = $l4; $t202 = $l8; if ($t201 < 0 || $t201 + 4 > $__astroPHP_N) __oob($t201);
$__astroPHP_M[$t201] = chr($t202 & 255); $__astroPHP_M[$t201 + 1] = chr(($t202 >> 8) & 255); $__astroPHP_M[$t201 + 2] = chr(($t202 >> 16) & 255); $__astroPHP_M[$t201 + 3] = chr(($t202 >> 24) & 255);
$t203 = (($l4 + 5) & 0xFFFFFFFF); $t204 = 0; if ($t203 < 0 || $t203 + 1 > $__astroPHP_N) __oob($t203);
$__astroPHP_M[$t203] = chr($t204 & 255);
$l9 = ($l5 + 4294967280) & 0xFFFFFFFF;
$l5 = $l9;
$l4 = ($l4 + 16) & 0xFFFFFFFF;
$t205 = $l9;
if ($t205) { continue 1; }
break;
}
$t206 = $l1 + 200; $t207 = $l6; if ($t206 < 0 || $t206 + 4 > $__astroPHP_N) __oob($t206);
$__astroPHP_M[$t206] = chr($t207 & 255); $__astroPHP_M[$t206 + 1] = chr(($t207 >> 8) & 255); $__astroPHP_M[$t206 + 2] = chr(($t207 >> 16) & 255); $__astroPHP_M[$t206 + 3] = chr(($t207 >> 24) & 255);
} while (false);
$t208 = $l1 + 288; $t209 = $l14; if ($t208 < 0 || $t208 + 8 > $__astroPHP_N) __oob($t208);
__st64($__astroPHP_M, $t208, $t209);
$t210 = $l1 + 72; $t211 = 0; if ($t210 < 0 || $t210 + 8 > $__astroPHP_N) __oob($t210);
__st64($__astroPHP_M, $t210, $t211);
$t212 = $l1 + 64; $t213 = 0; if ($t212 < 0 || $t212 + 8 > $__astroPHP_N) __oob($t212);
__st64($__astroPHP_M, $t212, $t213);
$t214 = $l1 + 204; $t215 = 0; if ($t214 < 0 || $t214 + 2 > $__astroPHP_N) __oob($t214);
$__astroPHP_M[$t214] = chr($t215 & 255); $__astroPHP_M[$t214 + 1] = chr(($t215 >> 8) & 255);
$t216 = $l1 + 296; $t217 = $l12; if ($t216 < 0 || $t216 + 8 > $__astroPHP_N) __oob($t216);
__st64($__astroPHP_M, $t216, $t217);
continue 6;
} while (false);
C1790::f1790($l9 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
$l4 = ($l12 & 0xFFFFFFFF);
$t218 = ((((((__shru64($l12, 32)) & 0xFFFFFFFF)) - $l4) & 0xFFFFFFFF) !== 6);
if ($t218) { break 1; }
$t219 = $l1 + 304; if ($t219 < 0 || $t219 + 4 > $__astroPHP_N) __oob($t219);
$l4 = ((unpack('V', $__astroPHP_M, $t219)[1]) + $l4) & 0xFFFFFFFF;
$t220 = $l4; if ($t220 < 0 || $t220 + 4 > $__astroPHP_N) __oob($t220);
$t221 = (($l4 + 4) & 0xFFFFFFFF); if ($t221 < 0 || $t221 + 2 > $__astroPHP_N) __oob($t221);
$t222 = ((((unpack('V', $__astroPHP_M, $t220)[1]) ^ 1769104243) | (((ord($__astroPHP_M[$t221]) | (ord($__astroPHP_M[$t221 + 1]) << 8))) ^ 29808)) === 0);
if ($t222) { break 2; }
} while (false);
$t223 = C460::f460($l1, $l5, 1);
$l4 = $t223;
do {
$t224 = $l3 + 100; if ($t224 < 0 || $t224 + 4 > $__astroPHP_N) __oob($t224);
$t225 = $l3 + 104; if ($t225 < 0 || $t225 + 4 > $__astroPHP_N) __oob($t225);
$l5 = unpack('V', $__astroPHP_M, $t225)[1];
$t226 = ((unpack('V', $__astroPHP_M, $t224)[1]) === $l5);
if ($t226) { break 1; }
$l4 = $l4;
break 3;
} while (false);
$l4 = $l4;
$t227 = C153::f153(($l3 + 96) & 0xFFFFFFFF, $l5, 1);
$l5 = $t227 & 255;
$t228 = ($l5 === 2);
if ($t228) { break 2; }
C1790::f1790($l5 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C915::f915(($l3 + 64) & 0xFFFFFFFF, $l1, $l5, 1);
$t229 = $l3 + 68; if ($t229 < 0 || $t229 + 4 > $__astroPHP_N) __oob($t229);
$l4 = unpack('V', $__astroPHP_M, $t229)[1];
do {
$t230 = $l3 + 100; if ($t230 < 0 || $t230 + 4 > $__astroPHP_N) __oob($t230);
$t231 = $l3 + 104; if ($t231 < 0 || $t231 + 4 > $__astroPHP_N) __oob($t231);
$l5 = unpack('V', $__astroPHP_M, $t231)[1];
$t232 = ((unpack('V', $__astroPHP_M, $t230)[1]) === $l5);
if ($t232) { break 1; }
$l4 = $l4;
break 2;
} while (false);
$l4 = $l4;
$t233 = C153::f153(($l3 + 96) & 0xFFFFFFFF, $l5, 1);
$l5 = $t233 & 255;
$t234 = ($l5 !== 2);
if ($t234) { break 2; }
} while (false);
$t235 = $l3 + 96; if ($t235 < 0 || $t235 + 4 > $__astroPHP_N) __oob($t235);
$t236 = $l3 + 100; if ($t236 < 0 || $t236 + 4 > $__astroPHP_N) __oob($t236);
$l5 = unpack('V', $__astroPHP_M, $t236)[1];
$l9 = ((unpack('V', $__astroPHP_M, $t235)[1]) + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t237 = $l9 + 4; $t238 = $l4; if ($t237 < 0 || $t237 + 4 > $__astroPHP_N) __oob($t237);
$__astroPHP_M[$t237] = chr($t238 & 255); $__astroPHP_M[$t237 + 1] = chr(($t238 >> 8) & 255); $__astroPHP_M[$t237 + 2] = chr(($t238 >> 16) & 255); $__astroPHP_M[$t237 + 3] = chr(($t238 >> 24) & 255);
$t239 = $l9; $t240 = 1; if ($t239 < 0 || $t239 + 1 > $__astroPHP_N) __oob($t239);
$__astroPHP_M[$t239] = chr($t240 & 255);
$t241 = $l3 + 100; $t242 = ($l5 + 1) & 0xFFFFFFFF; if ($t241 < 0 || $t241 + 4 > $__astroPHP_N) __oob($t241);
$__astroPHP_M[$t241] = chr($t242 & 255); $__astroPHP_M[$t241 + 1] = chr(($t242 >> 8) & 255); $__astroPHP_M[$t241 + 2] = chr(($t242 >> 16) & 255); $__astroPHP_M[$t241 + 3] = chr(($t242 >> 24) & 255);
$t243 = $l1 + 296; if ($t243 < 0 || $t243 + 1 > $__astroPHP_N) __oob($t243);
$t244 = ord($__astroPHP_M[$t243]);
if ($t244) { continue 5; }
do {
do {
$t245 = $l1 + 160; if ($t245 < 0 || $t245 + 4 > $__astroPHP_N) __oob($t245);
$l4 = unpack('V', $__astroPHP_M, $t245)[1];
$t246 = $l4;
if ($t246) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t247 = $l1 + 160; $t248 = $l4; if ($t247 < 0 || $t247 + 4 > $__astroPHP_N) __oob($t247);
$__astroPHP_M[$t247] = chr($t248 & 255); $__astroPHP_M[$t247 + 1] = chr(($t248 >> 8) & 255); $__astroPHP_M[$t247 + 2] = chr(($t248 >> 16) & 255); $__astroPHP_M[$t247 + 3] = chr(($t248 >> 24) & 255);
$t249 = $l1 + 156; if ($t249 < 0 || $t249 + 4 > $__astroPHP_N) __oob($t249);
$t250 = (((unpack('V', $__astroPHP_M, $t249)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t250 < 0 || $t250 + 4 > $__astroPHP_N) __oob($t250);
$l4 = unpack('V', $__astroPHP_M, $t250)[1];
} while (false);
$l4 = $l4;
$t251 = $l3 + 112; $t252 = $l4; if ($t251 < 0 || $t251 + 4 > $__astroPHP_N) __oob($t251);
$__astroPHP_M[$t251] = chr($t252 & 255); $__astroPHP_M[$t251 + 1] = chr(($t252 >> 8) & 255); $__astroPHP_M[$t251 + 2] = chr(($t252 >> 16) & 255); $__astroPHP_M[$t251 + 3] = chr(($t252 >> 24) & 255);
do {
$t253 = ($l4 === 0);
if ($t253) { break 1; }
C208::f208(($l3 + 112) & 0xFFFFFFFF);
} while (false);
C151::f151(($l3 + 112) & 0xFFFFFFFF, $l1);
$t254 = $l3 + 112; if ($t254 < 0 || $t254 + 8 > $__astroPHP_N) __oob($t254);
$l12 = unpack('P', $__astroPHP_M, $t254)[1];
$t255 = $l3 + 120; if ($t255 < 0 || $t255 + 8 > $__astroPHP_N) __oob($t255);
$t256 = $l1 + 296; $t257 = unpack('P', $__astroPHP_M, $t255)[1]; if ($t256 < 0 || $t256 + 8 > $__astroPHP_N) __oob($t256);
__st64($__astroPHP_M, $t256, $t257);
$t258 = $l1 + 288; $t259 = $l12; if ($t258 < 0 || $t258 + 8 > $__astroPHP_N) __oob($t258);
__st64($__astroPHP_M, $t258, $t259);
continue 5;
} while (false);
C1790::f1790($l5 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t260 = C454::f454($l1, $l5, 1);
$l4 = $t260;
do {
do {
$t261 = $l3 + 100; if ($t261 < 0 || $t261 + 4 > $__astroPHP_N) __oob($t261);
$t262 = $l3 + 104; if ($t262 < 0 || $t262 + 4 > $__astroPHP_N) __oob($t262);
$l5 = unpack('V', $__astroPHP_M, $t262)[1];
$t263 = ((unpack('V', $__astroPHP_M, $t261)[1]) !== $l5);
if ($t263) { break 1; }
$t264 = C153::f153(($l3 + 96) & 0xFFFFFFFF, $l5, 1);
$l5 = $t264 & 255;
$t265 = ($l5 !== 2);
if ($t265) { break 2; }
} while (false);
$t266 = $l3 + 96; if ($t266 < 0 || $t266 + 4 > $__astroPHP_N) __oob($t266);
$t267 = $l3 + 100; if ($t267 < 0 || $t267 + 4 > $__astroPHP_N) __oob($t267);
$l5 = unpack('V', $__astroPHP_M, $t267)[1];
$l9 = ((unpack('V', $__astroPHP_M, $t266)[1]) + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t268 = $l9 + 4; $t269 = $l4; if ($t268 < 0 || $t268 + 4 > $__astroPHP_N) __oob($t268);
$__astroPHP_M[$t268] = chr($t269 & 255); $__astroPHP_M[$t268 + 1] = chr(($t269 >> 8) & 255); $__astroPHP_M[$t268 + 2] = chr(($t269 >> 16) & 255); $__astroPHP_M[$t268 + 3] = chr(($t269 >> 24) & 255);
$t270 = $l9; $t271 = 2; if ($t270 < 0 || $t270 + 1 > $__astroPHP_N) __oob($t270);
$__astroPHP_M[$t270] = chr($t271 & 255);
$t272 = $l3 + 100; $t273 = ($l5 + 1) & 0xFFFFFFFF; if ($t272 < 0 || $t272 + 4 > $__astroPHP_N) __oob($t272);
$__astroPHP_M[$t272] = chr($t273 & 255); $__astroPHP_M[$t272 + 1] = chr(($t273 >> 8) & 255); $__astroPHP_M[$t272 + 2] = chr(($t273 >> 16) & 255); $__astroPHP_M[$t272 + 3] = chr(($t273 >> 24) & 255);
$t274 = $l1 + 296; if ($t274 < 0 || $t274 + 1 > $__astroPHP_N) __oob($t274);
$t275 = ord($__astroPHP_M[$t274]);
if ($t275) { continue 4; }
do {
do {
$t276 = $l1 + 160; if ($t276 < 0 || $t276 + 4 > $__astroPHP_N) __oob($t276);
$l4 = unpack('V', $__astroPHP_M, $t276)[1];
$t277 = $l4;
if ($t277) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t278 = $l1 + 160; $t279 = $l4; if ($t278 < 0 || $t278 + 4 > $__astroPHP_N) __oob($t278);
$__astroPHP_M[$t278] = chr($t279 & 255); $__astroPHP_M[$t278 + 1] = chr(($t279 >> 8) & 255); $__astroPHP_M[$t278 + 2] = chr(($t279 >> 16) & 255); $__astroPHP_M[$t278 + 3] = chr(($t279 >> 24) & 255);
$t280 = $l1 + 156; if ($t280 < 0 || $t280 + 4 > $__astroPHP_N) __oob($t280);
$t281 = (((unpack('V', $__astroPHP_M, $t280)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t281 < 0 || $t281 + 4 > $__astroPHP_N) __oob($t281);
$l4 = unpack('V', $__astroPHP_M, $t281)[1];
} while (false);
$l4 = $l4;
$t282 = $l3 + 112; $t283 = $l4; if ($t282 < 0 || $t282 + 4 > $__astroPHP_N) __oob($t282);
$__astroPHP_M[$t282] = chr($t283 & 255); $__astroPHP_M[$t282 + 1] = chr(($t283 >> 8) & 255); $__astroPHP_M[$t282 + 2] = chr(($t283 >> 16) & 255); $__astroPHP_M[$t282 + 3] = chr(($t283 >> 24) & 255);
do {
$t284 = ($l4 === 0);
if ($t284) { break 1; }
C208::f208(($l3 + 112) & 0xFFFFFFFF);
} while (false);
C151::f151(($l3 + 112) & 0xFFFFFFFF, $l1);
$t285 = $l3 + 112; if ($t285 < 0 || $t285 + 8 > $__astroPHP_N) __oob($t285);
$l12 = unpack('P', $__astroPHP_M, $t285)[1];
$t286 = $l3 + 120; if ($t286 < 0 || $t286 + 8 > $__astroPHP_N) __oob($t286);
$t287 = $l1 + 296; $t288 = unpack('P', $__astroPHP_M, $t286)[1]; if ($t287 < 0 || $t287 + 8 > $__astroPHP_N) __oob($t287);
__st64($__astroPHP_M, $t287, $t288);
$t289 = $l1 + 288; $t290 = $l12; if ($t289 < 0 || $t289 + 8 > $__astroPHP_N) __oob($t289);
__st64($__astroPHP_M, $t289, $t290);
continue 4;
} while (false);
C1790::f1790($l5 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t291 = C453::f453($l1);
$l4 = $t291;
do {
do {
$t292 = $l3 + 100; if ($t292 < 0 || $t292 + 4 > $__astroPHP_N) __oob($t292);
$t293 = $l3 + 104; if ($t293 < 0 || $t293 + 4 > $__astroPHP_N) __oob($t293);
$l5 = unpack('V', $__astroPHP_M, $t293)[1];
$t294 = ((unpack('V', $__astroPHP_M, $t292)[1]) !== $l5);
if ($t294) { break 1; }
$t295 = C153::f153(($l3 + 96) & 0xFFFFFFFF, $l5, 1);
$l5 = $t295 & 255;
$t296 = ($l5 !== 2);
if ($t296) { break 2; }
} while (false);
$t297 = $l3 + 96; if ($t297 < 0 || $t297 + 4 > $__astroPHP_N) __oob($t297);
$t298 = $l3 + 100; if ($t298 < 0 || $t298 + 4 > $__astroPHP_N) __oob($t298);
$l5 = unpack('V', $__astroPHP_M, $t298)[1];
$l9 = ((unpack('V', $__astroPHP_M, $t297)[1]) + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t299 = $l9 + 4; $t300 = $l4; if ($t299 < 0 || $t299 + 4 > $__astroPHP_N) __oob($t299);
$__astroPHP_M[$t299] = chr($t300 & 255); $__astroPHP_M[$t299 + 1] = chr(($t300 >> 8) & 255); $__astroPHP_M[$t299 + 2] = chr(($t300 >> 16) & 255); $__astroPHP_M[$t299 + 3] = chr(($t300 >> 24) & 255);
$t301 = $l9; $t302 = 0; if ($t301 < 0 || $t301 + 1 > $__astroPHP_N) __oob($t301);
$__astroPHP_M[$t301] = chr($t302 & 255);
$t303 = $l3 + 100; $t304 = ($l5 + 1) & 0xFFFFFFFF; if ($t303 < 0 || $t303 + 4 > $__astroPHP_N) __oob($t303);
$__astroPHP_M[$t303] = chr($t304 & 255); $__astroPHP_M[$t303 + 1] = chr(($t304 >> 8) & 255); $__astroPHP_M[$t303 + 2] = chr(($t304 >> 16) & 255); $__astroPHP_M[$t303 + 3] = chr(($t304 >> 24) & 255);
continue 3;
} while (false);
C1790::f1790($l5 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = ($l12 & 0xFFFFFFFF);
do {
$t305 = (((($l4 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t305) { break 1; }
$t306 = $l1 + 298; if ($t306 < 0 || $t306 + 1 > $__astroPHP_N) __oob($t306);
$t307 = (((ord($__astroPHP_M[$t306])) & 1) === 0);
if ($t307) { break 1; }
C150::f150($l1, $l5, ((__shru64($l12, 32)) & 0xFFFFFFFF));
} while (false);
$t308 = $l1 + 292; if ($t308 < 0 || $t308 + 4 > $__astroPHP_N) __oob($t308);
$t309 = $l1 + 548; $t310 = unpack('V', $__astroPHP_M, $t308)[1]; if ($t309 < 0 || $t309 + 4 > $__astroPHP_N) __oob($t309);
$__astroPHP_M[$t309] = chr($t310 & 255); $__astroPHP_M[$t309 + 1] = chr(($t310 >> 8) & 255); $__astroPHP_M[$t309 + 2] = chr(($t310 >> 16) & 255); $__astroPHP_M[$t309 + 3] = chr(($t310 >> 24) & 255);
C151::f151(($l3 + 112) & 0xFFFFFFFF, $l1);
$t311 = $l3 + 112; if ($t311 < 0 || $t311 + 8 > $__astroPHP_N) __oob($t311);
$l12 = unpack('P', $__astroPHP_M, $t311)[1];
$t312 = $l3 + 120; if ($t312 < 0 || $t312 + 8 > $__astroPHP_N) __oob($t312);
$l14 = unpack('P', $__astroPHP_M, $t312)[1];
$t313 = $l1 + 296; $t314 = $l14; if ($t313 < 0 || $t313 + 8 > $__astroPHP_N) __oob($t313);
__st64($__astroPHP_M, $t313, $t314);
$t315 = $l1 + 288; $t316 = $l12; if ($t315 < 0 || $t315 + 8 > $__astroPHP_N) __oob($t315);
__st64($__astroPHP_M, $t315, $t316);
do {
do {
do {
do {
$t317 = (((($l14 & 0xFFFFFFFF)) & 255) !== 102);
if ($t317) { break 1; }
$t318 = $l1 + 548; $t319 = __shru64($l12, 32); if ($t318 < 0 || $t318 + 4 > $__astroPHP_N) __oob($t318);
$__astroPHP_M[$t318] = chr($t319 & 255); $__astroPHP_M[$t318 + 1] = chr(($t319 >> 8) & 255); $__astroPHP_M[$t318 + 2] = chr(($t319 >> 16) & 255); $__astroPHP_M[$t318 + 3] = chr(($t319 >> 24) & 255);
C151::f151(($l3 + 112) & 0xFFFFFFFF, $l1);
$t320 = $l3 + 112; if ($t320 < 0 || $t320 + 8 > $__astroPHP_N) __oob($t320);
$l12 = unpack('P', $__astroPHP_M, $t320)[1];
$t321 = $l3 + 120; if ($t321 < 0 || $t321 + 8 > $__astroPHP_N) __oob($t321);
$t322 = $l1 + 296; $t323 = unpack('P', $__astroPHP_M, $t321)[1]; if ($t322 < 0 || $t322 + 8 > $__astroPHP_N) __oob($t322);
__st64($__astroPHP_M, $t322, $t323);
$t324 = $l1 + 288; $t325 = $l12; if ($t324 < 0 || $t324 + 8 > $__astroPHP_N) __oob($t324);
__st64($__astroPHP_M, $t324, $t325);
C451::f451(($l3 + 80) & 0xFFFFFFFF, $l1);
$t326 = $l3 + 84; if ($t326 < 0 || $t326 + 4 > $__astroPHP_N) __oob($t326);
$l8 = unpack('V', $__astroPHP_M, $t326)[1];
$t327 = $l3 + 80; if ($t327 < 0 || $t327 + 1 > $__astroPHP_N) __oob($t327);
$l6 = ord($__astroPHP_M[$t327]);
C452::f452($l1, 132);
$t328 = $l1 + 548; if ($t328 < 0 || $t328 + 4 > $__astroPHP_N) __oob($t328);
$l7 = unpack('V', $__astroPHP_M, $t328)[1];
$t329 = $l1 + 544; if ($t329 < 0 || $t329 + 4 > $__astroPHP_N) __oob($t329);
$l11 = unpack('V', $__astroPHP_M, $t329)[1];
$t330 = $l11 + 8; if ($t330 < 0 || $t330 + 4 > $__astroPHP_N) __oob($t330);
$l9 = unpack('V', $__astroPHP_M, $t330)[1];
$t331 = $l9 + 16; if ($t331 < 0 || $t331 + 4 > $__astroPHP_N) __oob($t331);
$l10 = unpack('V', $__astroPHP_M, $t331)[1];
$t332 = ($l10 >= 20);
if ($t332) { break 2; }
$l4 = 0;
break 3;
} while (false);
C451::f451(($l3 + 88) & 0xFFFFFFFF, $l1);
$t333 = $l3 + 92; if ($t333 < 0 || $t333 + 4 > $__astroPHP_N) __oob($t333);
$l8 = unpack('V', $__astroPHP_M, $t333)[1];
$t334 = $l3 + 88; if ($t334 < 0 || $t334 + 1 > $__astroPHP_N) __oob($t334);
$l6 = ord($__astroPHP_M[$t334]);
C452::f452($l1, 132);
$t335 = $l1 + 548; if ($t335 < 0 || $t335 + 4 > $__astroPHP_N) __oob($t335);
$l7 = unpack('V', $__astroPHP_M, $t335)[1];
do {
do {
$t336 = $l1 + 544; if ($t336 < 0 || $t336 + 4 > $__astroPHP_N) __oob($t336);
$l11 = unpack('V', $__astroPHP_M, $t336)[1];
$t337 = $l11 + 8; if ($t337 < 0 || $t337 + 4 > $__astroPHP_N) __oob($t337);
$l9 = unpack('V', $__astroPHP_M, $t337)[1];
$t338 = $l9 + 16; if ($t338 < 0 || $t338 + 4 > $__astroPHP_N) __oob($t338);
$l10 = unpack('V', $__astroPHP_M, $t338)[1];
$t339 = ($l10 >= 28);
if ($t339) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$l10 = (($l10 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t340 = $l9; if ($t340 < 0 || $t340 + 4 > $__astroPHP_N) __oob($t340);
$t341 = ($l10 < (unpack('V', $__astroPHP_M, $t340)[1]));
if ($t341) { break 1; }
$t342 = $l9 + 16; $t343 = $l10; if ($t342 < 0 || $t342 + 4 > $__astroPHP_N) __oob($t342);
$__astroPHP_M[$t342] = chr($t343 & 255); $__astroPHP_M[$t342 + 1] = chr(($t343 >> 8) & 255); $__astroPHP_M[$t342 + 2] = chr(($t343 >> 16) & 255); $__astroPHP_M[$t342 + 3] = chr(($t343 >> 24) & 255);
$l4 = $l10;
} while (false);
$l9 = $l4;
$l4 = $l9;
do {
$t344 = $l9;
if ($t344) { break 1; }
$t345 = C1786::f1786($l11, 4, 28);
$l4 = $t345;
} while (false);
$l4 = $l4;
$t346 = ($l4 === 0);
if ($t346) { break 5; }
$t347 = $l4 + 8; $t348 = $l6; if ($t347 < 0 || $t347 + 1 > $__astroPHP_N) __oob($t347);
$__astroPHP_M[$t347] = chr($t348 & 255);
$t349 = $l4 + 4; $t350 = $l7; if ($t349 < 0 || $t349 + 4 > $__astroPHP_N) __oob($t349);
$__astroPHP_M[$t349] = chr($t350 & 255); $__astroPHP_M[$t349 + 1] = chr(($t350 >> 8) & 255); $__astroPHP_M[$t349 + 2] = chr(($t350 >> 16) & 255); $__astroPHP_M[$t349 + 3] = chr(($t350 >> 24) & 255);
$t351 = $l4; $t352 = $l5; if ($t351 < 0 || $t351 + 4 > $__astroPHP_N) __oob($t351);
$__astroPHP_M[$t351] = chr($t352 & 255); $__astroPHP_M[$t351 + 1] = chr(($t352 >> 8) & 255); $__astroPHP_M[$t351 + 2] = chr(($t352 >> 16) & 255); $__astroPHP_M[$t351 + 3] = chr(($t352 >> 24) & 255);
$t353 = $l4 + 24; $t354 = 4294967295; if ($t353 < 0 || $t353 + 4 > $__astroPHP_N) __oob($t353);
$__astroPHP_M[$t353] = chr($t354 & 255); $__astroPHP_M[$t353 + 1] = chr(($t354 >> 8) & 255); $__astroPHP_M[$t353 + 2] = chr(($t354 >> 16) & 255); $__astroPHP_M[$t353 + 3] = chr(($t354 >> 24) & 255);
$t355 = $l4 + 12; $t356 = $l8; if ($t355 < 0 || $t355 + 4 > $__astroPHP_N) __oob($t355);
$__astroPHP_M[$t355] = chr($t356 & 255); $__astroPHP_M[$t355 + 1] = chr(($t356 >> 8) & 255); $__astroPHP_M[$t355 + 2] = chr(($t356 >> 16) & 255); $__astroPHP_M[$t355 + 3] = chr(($t356 >> 24) & 255);
do {
$t357 = $l3 + 100; if ($t357 < 0 || $t357 + 4 > $__astroPHP_N) __oob($t357);
$t358 = $l3 + 104; if ($t358 < 0 || $t358 + 4 > $__astroPHP_N) __oob($t358);
$l9 = unpack('V', $__astroPHP_M, $t358)[1];
$t359 = ((unpack('V', $__astroPHP_M, $t357)[1]) === $l9);
if ($t359) { break 1; }
$l5 = 3;
$l4 = $l4;
break 4;
} while (false);
$l5 = 3;
$l4 = $l4;
$t360 = C153::f153(($l3 + 96) & 0xFFFFFFFF, $l9, 1);
$l9 = $t360 & 255;
$t361 = ($l9 === 2);
if ($t361) { break 3; }
C1790::f1790($l9 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 0;
$l10 = (($l10 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t362 = $l9; if ($t362 < 0 || $t362 + 4 > $__astroPHP_N) __oob($t362);
$t363 = ($l10 < (unpack('V', $__astroPHP_M, $t362)[1]));
if ($t363) { break 1; }
$t364 = $l9 + 16; $t365 = $l10; if ($t364 < 0 || $t364 + 4 > $__astroPHP_N) __oob($t364);
$__astroPHP_M[$t364] = chr($t365 & 255); $__astroPHP_M[$t364 + 1] = chr(($t365 >> 8) & 255); $__astroPHP_M[$t364 + 2] = chr(($t365 >> 16) & 255); $__astroPHP_M[$t364 + 3] = chr(($t365 >> 24) & 255);
$l4 = $l10;
} while (false);
$l9 = $l4;
$l4 = $l9;
do {
$t366 = $l9;
if ($t366) { break 1; }
$t367 = C1786::f1786($l11, 4, 20);
$l4 = $t367;
} while (false);
$l4 = $l4;
$t368 = ($l4 === 0);
if ($t368) { break 3; }
$t369 = $l4 + 8; $t370 = $l6; if ($t369 < 0 || $t369 + 1 > $__astroPHP_N) __oob($t369);
$__astroPHP_M[$t369] = chr($t370 & 255);
$t371 = $l4 + 4; $t372 = $l7; if ($t371 < 0 || $t371 + 4 > $__astroPHP_N) __oob($t371);
$__astroPHP_M[$t371] = chr($t372 & 255); $__astroPHP_M[$t371 + 1] = chr(($t372 >> 8) & 255); $__astroPHP_M[$t371 + 2] = chr(($t372 >> 16) & 255); $__astroPHP_M[$t371 + 3] = chr(($t372 >> 24) & 255);
$t373 = $l4; $t374 = $l5; if ($t373 < 0 || $t373 + 4 > $__astroPHP_N) __oob($t373);
$__astroPHP_M[$t373] = chr($t374 & 255); $__astroPHP_M[$t373 + 1] = chr(($t374 >> 8) & 255); $__astroPHP_M[$t373 + 2] = chr(($t374 >> 16) & 255); $__astroPHP_M[$t373 + 3] = chr(($t374 >> 24) & 255);
$t375 = $l4 + 16; $t376 = 4294967295; if ($t375 < 0 || $t375 + 4 > $__astroPHP_N) __oob($t375);
$__astroPHP_M[$t375] = chr($t376 & 255); $__astroPHP_M[$t375 + 1] = chr(($t376 >> 8) & 255); $__astroPHP_M[$t375 + 2] = chr(($t376 >> 16) & 255); $__astroPHP_M[$t375 + 3] = chr(($t376 >> 24) & 255);
$t377 = $l4 + 12; $t378 = $l8; if ($t377 < 0 || $t377 + 4 > $__astroPHP_N) __oob($t377);
$__astroPHP_M[$t377] = chr($t378 & 255); $__astroPHP_M[$t377 + 1] = chr(($t378 >> 8) & 255); $__astroPHP_M[$t377 + 2] = chr(($t378 >> 16) & 255); $__astroPHP_M[$t377 + 3] = chr(($t378 >> 24) & 255);
do {
$t379 = $l3 + 100; if ($t379 < 0 || $t379 + 4 > $__astroPHP_N) __oob($t379);
$t380 = $l3 + 104; if ($t380 < 0 || $t380 + 4 > $__astroPHP_N) __oob($t380);
$l9 = unpack('V', $__astroPHP_M, $t380)[1];
$t381 = ((unpack('V', $__astroPHP_M, $t379)[1]) === $l9);
if ($t381) { break 1; }
$l5 = 4;
$l4 = $l4;
break 2;
} while (false);
$l5 = 4;
$l4 = $l4;
$t382 = C153::f153(($l3 + 96) & 0xFFFFFFFF, $l9, 1);
$l9 = $t382 & 255;
$t383 = ($l9 !== 2);
if ($t383) { break 4; }
} while (false);
$t384 = $l3 + 96; if ($t384 < 0 || $t384 + 4 > $__astroPHP_N) __oob($t384);
$t385 = $l3 + 100; if ($t385 < 0 || $t385 + 4 > $__astroPHP_N) __oob($t385);
$l9 = unpack('V', $__astroPHP_M, $t385)[1];
$l8 = ((unpack('V', $__astroPHP_M, $t384)[1]) + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t386 = $l8 + 4; $t387 = $l4; if ($t386 < 0 || $t386 + 4 > $__astroPHP_N) __oob($t386);
$__astroPHP_M[$t386] = chr($t387 & 255); $__astroPHP_M[$t386 + 1] = chr(($t387 >> 8) & 255); $__astroPHP_M[$t386 + 2] = chr(($t387 >> 16) & 255); $__astroPHP_M[$t386 + 3] = chr(($t387 >> 24) & 255);
$t388 = $l8; $t389 = $l5; if ($t388 < 0 || $t388 + 1 > $__astroPHP_N) __oob($t388);
$__astroPHP_M[$t388] = chr($t389 & 255);
$t390 = $l1 + 56; if ($t390 < 0 || $t390 + 4 > $__astroPHP_N) __oob($t390);
$t391 = $l1 + 48; if ($t391 < 0 || $t391 + 4 > $__astroPHP_N) __oob($t391);
$t392 = $l1 + 64; $t393 = ((unpack('V', $__astroPHP_M, $t390)[1]) - (unpack('V', $__astroPHP_M, $t391)[1])) & 0xFFFFFFFF; if ($t392 < 0 || $t392 + 4 > $__astroPHP_N) __oob($t392);
$__astroPHP_M[$t392] = chr($t393 & 255); $__astroPHP_M[$t392 + 1] = chr(($t393 >> 8) & 255); $__astroPHP_M[$t392 + 2] = chr(($t393 >> 16) & 255); $__astroPHP_M[$t392 + 3] = chr(($t393 >> 24) & 255);
$t394 = $l3 + 100; $t395 = ($l9 + 1) & 0xFFFFFFFF; if ($t394 < 0 || $t394 + 4 > $__astroPHP_N) __oob($t394);
$__astroPHP_M[$t394] = chr($t395 & 255); $__astroPHP_M[$t394 + 1] = chr(($t395 >> 8) & 255); $__astroPHP_M[$t394 + 2] = chr(($t395 >> 16) & 255); $__astroPHP_M[$t394 + 3] = chr(($t395 >> 24) & 255);
$t396 = C461::f461($l1);
$l4 = $t396;
$t397 = $l1 + 208; $t398 = $l4; if ($t397 < 0 || $t397 + 1 > $__astroPHP_N) __oob($t397);
$__astroPHP_M[$t397] = chr($t398 & 255);
$t399 = $l1 + 72; if ($t399 < 0 || $t399 + 8 > $__astroPHP_N) __oob($t399);
$l12 = ((unpack('P', $__astroPHP_M, $t399)[1]) & -256) | ($l4 & 255);
$t400 = $l1 + 72; $t401 = $l12; if ($t400 < 0 || $t400 + 8 > $__astroPHP_N) __oob($t400);
__st64($__astroPHP_M, $t400, $t401);
$t402 = $l1 + 56; if ($t402 < 0 || $t402 + 4 > $__astroPHP_N) __oob($t402);
$t403 = $l1 + 48; if ($t403 < 0 || $t403 + 4 > $__astroPHP_N) __oob($t403);
$t404 = $l1 + 64; if ($t404 < 0 || $t404 + 8 > $__astroPHP_N) __oob($t404);
$l13 = unpack('P', $__astroPHP_M, $t404)[1];
$l14 = (((((unpack('V', $__astroPHP_M, $t402)[1]) - (unpack('V', $__astroPHP_M, $t403)[1])) & 0xFFFFFFFF)) << (32 & 63)) | ($l13 & 4294967295);
$t405 = $l1 + 64; $t406 = $l14; if ($t405 < 0 || $t405 + 8 > $__astroPHP_N) __oob($t405);
__st64($__astroPHP_M, $t405, $t406);
do {
$t407 = $l1 + 200; if ($t407 < 0 || $t407 + 4 > $__astroPHP_N) __oob($t407);
$l4 = unpack('V', $__astroPHP_M, $t407)[1];
$t408 = $l1 + 184; if ($t408 < 0 || $t408 + 4 > $__astroPHP_N) __oob($t408);
$l6 = unpack('V', $__astroPHP_M, $t408)[1];
$t409 = ($l4 >= $l6);
if ($t409) { break 1; }
$l8 = ($l13 & 0xFFFFFFFF);
$l4 = ($l4 << (4 & 31)) & 0xFFFFFFFF;
$l5 = ((($l6 << (4 & 31)) & 0xFFFFFFFF) - $l4) & 0xFFFFFFFF;
$t410 = $l1 + 180; if ($t410 < 0 || $t410 + 4 > $__astroPHP_N) __oob($t410);
$l4 = ((((unpack('V', $__astroPHP_M, $t410)[1]) + $l4) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
$t411 = $l4; $t412 = $l8; if ($t411 < 0 || $t411 + 4 > $__astroPHP_N) __oob($t411);
$__astroPHP_M[$t411] = chr($t412 & 255); $__astroPHP_M[$t411 + 1] = chr(($t412 >> 8) & 255); $__astroPHP_M[$t411 + 2] = chr(($t412 >> 16) & 255); $__astroPHP_M[$t411 + 3] = chr(($t412 >> 24) & 255);
$t413 = (($l4 + 5) & 0xFFFFFFFF); $t414 = 0; if ($t413 < 0 || $t413 + 1 > $__astroPHP_N) __oob($t413);
$__astroPHP_M[$t413] = chr($t414 & 255);
$l9 = ($l5 + 4294967280) & 0xFFFFFFFF;
$l5 = $l9;
$l4 = ($l4 + 16) & 0xFFFFFFFF;
$t415 = $l9;
if ($t415) { continue 1; }
break;
}
$t416 = $l1 + 200; $t417 = $l6; if ($t416 < 0 || $t416 + 4 > $__astroPHP_N) __oob($t416);
$__astroPHP_M[$t416] = chr($t417 & 255); $__astroPHP_M[$t416 + 1] = chr(($t417 >> 8) & 255); $__astroPHP_M[$t416 + 2] = chr(($t417 >> 16) & 255); $__astroPHP_M[$t416 + 3] = chr(($t417 >> 24) & 255);
} while (false);
$t418 = $l1 + 288; $t419 = $l14; if ($t418 < 0 || $t418 + 8 > $__astroPHP_N) __oob($t418);
__st64($__astroPHP_M, $t418, $t419);
$t420 = $l1 + 72; $t421 = 0; if ($t420 < 0 || $t420 + 8 > $__astroPHP_N) __oob($t420);
__st64($__astroPHP_M, $t420, $t421);
$t422 = $l1 + 64; $t423 = 0; if ($t422 < 0 || $t422 + 8 > $__astroPHP_N) __oob($t422);
__st64($__astroPHP_M, $t422, $t423);
$t424 = $l1 + 204; $t425 = 0; if ($t424 < 0 || $t424 + 2 > $__astroPHP_N) __oob($t424);
$__astroPHP_M[$t424] = chr($t425 & 255); $__astroPHP_M[$t424 + 1] = chr(($t425 >> 8) & 255);
$t426 = $l1 + 296; $t427 = $l12; if ($t426 < 0 || $t426 + 8 > $__astroPHP_N) __oob($t426);
__st64($__astroPHP_M, $t426, $t427);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l9 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
