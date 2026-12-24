<?php
namespace AstroPHP\Internal\Generated;
final class C626 {
public static function f626($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 160) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
C496::f496(($l2 + 60) & 0xFFFFFFFF, $l1);
C558::f558(($l2 + 76) & 0xFFFFFFFF, $l1, 1, 1);
do {
do {
do {
do {
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ((ord($__astroPHP_M[$t1])) !== 87);
if ($t2) { break 1; }
$t3 = $l1 + 72; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$t4 = $l2 + 120; $t5 = unpack('P', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
__st64($__astroPHP_M, $t4, $t5);
$t6 = $l1 + 64; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$t7 = $l2 + 112; $t8 = unpack('P', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l1 + 56; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l2 + 140; $t11 = unpack('V', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l1 + 206; if ($t12 < 0 || $t12 + 2 > $__astroPHP_N) __oob($t12);
$t13 = $l2 + 148; $t14 = (ord($__astroPHP_M[$t12]) | (ord($__astroPHP_M[$t12 + 1]) << 8)); if ($t13 < 0 || $t13 + 2 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255);
$t15 = $l1 + 36; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l2 + 144; $t17 = unpack('V', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 160; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l4 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l2 + 132; $t20 = $l4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l2 + 128; $t22 = ($l4) ? 2147483649 : 2147483648; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
C151::f151(($l2 + 96) & 0xFFFFFFFF, $l1);
C207::f207($l1, ($l2 + 112) & 0xFFFFFFFF);
$t23 = $l2 + 104; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$t24 = ((ord($__astroPHP_M[$t23])) === 109);
if ($t24) { break 2; }
} while (false);
do {
$t25 = $l2 + 92; if ($t25 < 0 || $t25 + 2 > $__astroPHP_N) __oob($t25);
$l4 = __s16_32(ord($__astroPHP_M[$t25]) | (ord($__astroPHP_M[$t25 + 1]) << 8));
$t26 = (__s32($l4) > __s32(4294967295));
if ($t26) { break 1; }
C407::f407($l1, ($l2 + 76) & 0xFFFFFFFF, 28671, 0);
} while (false);
$l5 = ($l4 & 192) >> (6 & 31);
do {
$t27 = $l1 + 296; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$t28 = ((ord($__astroPHP_M[$t27])) !== 41);
if ($t28) { break 1; }
$t29 = C240::f240($l1);
$t30 = $t29;
if ($t30) { break 3; }
} while (false);
do {
$t31 = $l1 + 296; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$t32 = ((ord($__astroPHP_M[$t31])) !== 44);
if ($t32) { break 1; }
$t33 = C240::f240($l1);
$t34 = $t33;
if ($t34) { break 4; }
} while (false);
do {
do {
$t35 = $l1 + 296; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$l6 = ord($__astroPHP_M[$t35]);
$t36 = ($l6 === 55);
if ($t36) { break 1; }
$t37 = ($l6 !== 160);
if ($t37) { break 2; }
} while (false);
$t38 = $l4 & 16;
if ($t38) { break 1; }
C636::f636(($l2 + 48) & 0xFFFFFFFF, $l1);
$t39 = $l2 + 48; if ($t39 < 0 || $t39 + 1 > $__astroPHP_N) __oob($t39);
$l6 = ord($__astroPHP_M[$t39]);
$t40 = ($l6 === 255);
if ($t40) { break 1; }
$t41 = $l2 + 52; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
C643::f643(($l2 + 40) & 0xFFFFFFFF, $l1, $l3, $l5 & 1, $l6, unpack('V', $__astroPHP_M, $t41)[1], ($l2 + 76) & 0xFFFFFFFF, ($l2 + 60) & 0xFFFFFFFF);
$l4 = 1;
$t42 = $l2 + 44; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l1 = unpack('V', $__astroPHP_M, $t42)[1];
break 6;
} while (false);
do {
do {
$t43 = $l1 + 296; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$t44 = ((ord($__astroPHP_M[$t43])) !== 108);
if ($t44) { break 1; }
$t45 = C225::f225($l1);
$t46 = $t45;
if ($t46) { break 2; }
} while (false);
do {
do {
do {
$t47 = $l1 + 296; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$l6 = ord($__astroPHP_M[$t47]);
$t48 = ($l6 === 108);
if ($t48) { break 1; }
$t49 = ($l6 === 143);
if ($t49) { break 1; }
$t50 = ($l6 === 166);
if ($t50) { break 1; }
$t51 = (((($l6 + 107) & 0xFFFFFFFF) & 255) < 12);
if ($t51) { break 1; }
$t52 = (((($l6 + 4294967292) & 0xFFFFFFFF) & 255) >= 88);
if ($t52) { break 2; }
} while (false);
$t53 = $l4 & 1;
if ($t53) { break 2; }
C644::f644(($l2 + 16) & 0xFFFFFFFF, $l1, $l3, $l5 & 1, ($l2 + 76) & 0xFFFFFFFF, ($l2 + 60) & 0xFFFFFFFF);
$t54 = $l2 + 16; if ($t54 < 0 || $t54 + 1 > $__astroPHP_N) __oob($t54);
$l4 = ord($__astroPHP_M[$t54]);
$t55 = $l2 + 20; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l1 = unpack('V', $__astroPHP_M, $t55)[1];
break 8;
} while (false);
C138::f138($l1);
$t56 = $l1 + 544; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
C1590::f1590(($l2 + 32) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t56)[1]);
$t57 = $l2 + 32; if ($t57 < 0 || $t57 + 1 > $__astroPHP_N) __oob($t57);
$l4 = ord($__astroPHP_M[$t57]);
$t58 = $l2 + 36; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l1 = unpack('V', $__astroPHP_M, $t58)[1];
break 7;
} while (false);
$t59 = $l1 + 553; if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$l4 = ord($__astroPHP_M[$t59]);
$t60 = $l1 + 553; $t61 = $l4 | 64; if ($t60 < 0 || $t60 + 1 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255);
$t62 = $l2 + 68; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
$t63 = $l2 + 120; $t64 = unpack('P', $__astroPHP_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
__st64($__astroPHP_M, $t63, $t64);
$t65 = $l2 + 60; if ($t65 < 0 || $t65 + 8 > $__astroPHP_N) __oob($t65);
$t66 = $l2 + 112; $t67 = unpack('P', $__astroPHP_M, $t65)[1]; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
__st64($__astroPHP_M, $t66, $t67);
C644::f644(($l2 + 24) & 0xFFFFFFFF, $l1, $l3, $l5 & 1, ($l2 + 76) & 0xFFFFFFFF, ($l2 + 112) & 0xFFFFFFFF);
$t68 = $l2 + 28; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l5 = unpack('V', $__astroPHP_M, $t68)[1];
$t69 = $l2 + 24; if ($t69 < 0 || $t69 + 1 > $__astroPHP_N) __oob($t69);
$l6 = ord($__astroPHP_M[$t69]);
$t70 = $l1 + 553; $t71 = $l4; if ($t70 < 0 || $t70 + 1 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255);
$l4 = $l6;
$l1 = $l5;
break 6;
} while (false);
$l7 = ($l1 + 320) & 0xFFFFFFFF;
$t72 = $l2 + 60; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l4 = unpack('V', $__astroPHP_M, $t72)[1];
$t73 = $l2 + 64; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l6 = ($l4 + (__mul32((unpack('V', $__astroPHP_M, $t73)[1]), 20))) & 0xFFFFFFFF;
$l4 = $l4;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l9;
$l5 = $l5;
do {
do {
$l4 = $l4;
$t74 = ($l4 !== $l6);
if ($t74) { break 1; }
$l5 = $l5;
$l9 = $l4;
$l8 = $l8;
$l10 = 1;
break 2;
} while (false);
$t75 = $l4; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$l5 = unpack('V', $__astroPHP_M, $t75)[1];
$l9 = ($l4 + 20) & 0xFFFFFFFF;
$t76 = $l4 + 4; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l8 = unpack('V', $__astroPHP_M, $t76)[1];
$t77 = $l4 + 8; if ($t77 < 0 || $t77 + 1 > $__astroPHP_N) __oob($t77);
$l10 = (int)(((ord($__astroPHP_M[$t77])) === 255));
} while (false);
$l8 = $l8;
$l4 = $l9;
$l5 = $l5;
do {
$t78 = ($l10 === 0);
if ($t78) { break 1; }
$l5 = $l4;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l5;
$t79 = ($l4 === $l6);
if ($t79) { break 2; }
$l5 = ($l4 + 20) & 0xFFFFFFFF;
$t80 = (($l4 + 8) & 0xFFFFFFFF); if ($t80 < 0 || $t80 + 1 > $__astroPHP_N) __oob($t80);
$t81 = ((ord($__astroPHP_M[$t80])) !== 255);
if ($t81) { continue 1; }
break;
}
} while (false);
do {
$t82 = $l2 + 92; if ($t82 < 0 || $t82 + 2 > $__astroPHP_N) __oob($t82);
$t83 = ((((ord($__astroPHP_M[$t82]) | (ord($__astroPHP_M[$t82 + 1]) << 8))) & 61391) === 0);
if ($t83) { break 1; }
C411::f411($l1, ($l2 + 76) & 0xFFFFFFFF, 48, 1);
} while (false);
$l4 = 4;
$t84 = C645::f645($l1, $l3, ($l2 + 76) & 0xFFFFFFFF);
$l1 = $t84;
break 7;
} while (false);
$t85 = C646::f646($l5, $l8);
$l10 = $t85;
do {
$t86 = $l1 + 328; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$l9 = unpack('V', $__astroPHP_M, $t86)[1];
$t87 = $l1 + 320; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$t88 = ($l9 !== (unpack('V', $__astroPHP_M, $t87)[1]));
if ($t88) { break 1; }
C201::f201($l7);
} while (false);
$t89 = $l1 + 324; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$t90 = (((unpack('V', $__astroPHP_M, $t89)[1]) + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t91 = $l10; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255); $__astroPHP_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroPHP_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroPHP_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l1 + 328; $t93 = ($l9 + 1) & 0xFFFFFFFF; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroPHP_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroPHP_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$l5 = $l5;
$l4 = $l4;
$l9 = $l8;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = ($l1 + 320) & 0xFFFFFFFF;
$t94 = $l2 + 60; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$l9 = unpack('V', $__astroPHP_M, $t94)[1];
$t95 = $l2 + 64; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$l6 = ($l9 + (__mul32((unpack('V', $__astroPHP_M, $t95)[1]), 20))) & 0xFFFFFFFF;
$l9 = $l9;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l5;
$l10 = $l4;
do {
do {
$l4 = $l9;
$t96 = ($l4 !== $l6);
if ($t96) { break 1; }
$l5 = 1;
$l9 = $l10;
$l8 = $l8;
$l4 = $l4;
break 2;
} while (false);
$t97 = $l4 + 8; if ($t97 < 0 || $t97 + 1 > $__astroPHP_N) __oob($t97);
$l5 = (int)(((ord($__astroPHP_M[$t97])) === 255));
$t98 = $l4 + 4; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$l9 = unpack('V', $__astroPHP_M, $t98)[1];
$t99 = $l4; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$l8 = unpack('V', $__astroPHP_M, $t99)[1];
$l4 = ($l4 + 20) & 0xFFFFFFFF;
} while (false);
$l10 = $l4;
$l8 = $l8;
$l4 = $l9;
do {
do {
$t100 = ($l5 === 0);
if ($t100) { break 1; }
$l5 = $l10;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l5;
$t101 = ($l4 === $l6);
if ($t101) { break 2; }
$l5 = ($l4 + 20) & 0xFFFFFFFF;
$t102 = (($l4 + 8) & 0xFFFFFFFF); if ($t102 < 0 || $t102 + 1 > $__astroPHP_N) __oob($t102);
$t103 = ((ord($__astroPHP_M[$t102])) !== 255);
if ($t103) { continue 1; }
break;
}
} while (false);
do {
$t104 = $l2 + 92; if ($t104 < 0 || $t104 + 2 > $__astroPHP_N) __oob($t104);
$t105 = ((((ord($__astroPHP_M[$t104]) | (ord($__astroPHP_M[$t104 + 1]) << 8))) & 61439) === 0);
if ($t105) { break 1; }
C403::f403($l1, ($l2 + 76) & 0xFFFFFFFF, 0, 0);
} while (false);
do {
$t106 = $l1 + 296; if ($t106 < 0 || $t106 + 8 > $__astroPHP_N) __oob($t106);
$t107 = (((((((unpack('P', $__astroPHP_M, $t106)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t107) { break 1; }
$t108 = $l1 + 298; if ($t108 < 0 || $t108 + 1 > $__astroPHP_N) __oob($t108);
$t109 = (((ord($__astroPHP_M[$t108])) & 1) === 0);
if ($t109) { break 1; }
$t110 = $l1 + 288; if ($t110 < 0 || $t110 + 8 > $__astroPHP_N) __oob($t110);
$l11 = unpack('P', $__astroPHP_M, $t110)[1];
C150::f150($l1, ($l11 & 0xFFFFFFFF), ((__shru64($l11, 32)) & 0xFFFFFFFF));
} while (false);
$t111 = $l1 + 292; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$t112 = $l1 + 548; $t113 = unpack('V', $__astroPHP_M, $t111)[1]; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
C151::f151(($l2 + 112) & 0xFFFFFFFF, $l1);
$t114 = $l2 + 112; if ($t114 < 0 || $t114 + 8 > $__astroPHP_N) __oob($t114);
$l11 = unpack('P', $__astroPHP_M, $t114)[1];
$t115 = $l2 + 120; if ($t115 < 0 || $t115 + 8 > $__astroPHP_N) __oob($t115);
$t116 = $l1 + 296; $t117 = unpack('P', $__astroPHP_M, $t115)[1]; if ($t116 < 0 || $t116 + 8 > $__astroPHP_N) __oob($t116);
__st64($__astroPHP_M, $t116, $t117);
$t118 = $l1 + 288; $t119 = $l11; if ($t118 < 0 || $t118 + 8 > $__astroPHP_N) __oob($t118);
__st64($__astroPHP_M, $t118, $t119);
$t120 = $l1 + 553; if ($t120 < 0 || $t120 + 1 > $__astroPHP_N) __oob($t120);
$l6 = ord($__astroPHP_M[$t120]);
$t121 = $l1 + 553; $t122 = ($l6 & 241) | 4; if ($t121 < 0 || $t121 + 1 > $__astroPHP_N) __oob($t121);
$__astroPHP_M[$t121] = chr($t122 & 255);
C148::f148(($l2 + 112) & 0xFFFFFFFF, $l1, 109, 132);
$t123 = $l1 + 548; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$l9 = unpack('V', $__astroPHP_M, $t123)[1];
$t124 = $l1 + 544; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$l10 = unpack('V', $__astroPHP_M, $t124)[1];
$t125 = $l10 + 8; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$l5 = unpack('V', $__astroPHP_M, $t125)[1];
$t126 = $l5 + 16; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$l8 = unpack('V', $__astroPHP_M, $t126)[1];
$t127 = ($l8 >= 32);
if ($t127) { break 2; }
$l4 = 0;
break 4;
} while (false);
$t128 = C646::f646($l8, $l4);
$l9 = $t128;
do {
$t129 = $l1 + 328; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$l5 = unpack('V', $__astroPHP_M, $t129)[1];
$t130 = $l1 + 320; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$t131 = ($l5 !== (unpack('V', $__astroPHP_M, $t130)[1]));
if ($t131) { break 1; }
C201::f201($l7);
} while (false);
$t132 = $l1 + 324; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$t133 = (((unpack('V', $__astroPHP_M, $t132)[1]) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t134 = $l9; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$__astroPHP_M[$t133] = chr($t134 & 255); $__astroPHP_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroPHP_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroPHP_M[$t133 + 3] = chr(($t134 >> 24) & 255);
$t135 = $l1 + 328; $t136 = ($l5 + 1) & 0xFFFFFFFF; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$__astroPHP_M[$t135] = chr($t136 & 255); $__astroPHP_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroPHP_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroPHP_M[$t135 + 3] = chr(($t136 >> 24) & 255);
$l4 = $l4;
$l5 = $l8;
$l9 = $l10;
continue 2;
} while (false);
break;
}
$l4 = 0;
$l8 = (($l8 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t137 = $l5; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$t138 = ($l8 < (unpack('V', $__astroPHP_M, $t137)[1]));
if ($t138) { break 1; }
$t139 = $l5 + 16; $t140 = $l8; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$__astroPHP_M[$t139] = chr($t140 & 255); $__astroPHP_M[$t139 + 1] = chr(($t140 >> 8) & 255); $__astroPHP_M[$t139 + 2] = chr(($t140 >> 16) & 255); $__astroPHP_M[$t139 + 3] = chr(($t140 >> 24) & 255);
$l4 = $l8;
} while (false);
$l5 = $l4;
$l4 = $l5;
do {
$t141 = $l5;
if ($t141) { break 1; }
$t142 = C1786::f1786($l10, 4, 32);
$l4 = $t142;
} while (false);
$l4 = $l4;
$t143 = ($l4 === 0);
if ($t143) { break 3; }
$t144 = $l4 + 4; $t145 = $l9; if ($t144 < 0 || $t144 + 4 > $__astroPHP_N) __oob($t144);
$__astroPHP_M[$t144] = chr($t145 & 255); $__astroPHP_M[$t144 + 1] = chr(($t145 >> 8) & 255); $__astroPHP_M[$t144 + 2] = chr(($t145 >> 16) & 255); $__astroPHP_M[$t144 + 3] = chr(($t145 >> 24) & 255);
$t146 = $l4; $t147 = ($l11 & 0xFFFFFFFF); if ($t146 < 0 || $t146 + 4 > $__astroPHP_N) __oob($t146);
$__astroPHP_M[$t146] = chr($t147 & 255); $__astroPHP_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroPHP_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroPHP_M[$t146 + 3] = chr(($t147 >> 24) & 255);
$t148 = $l4 + 24; $t149 = 4294967295; if ($t148 < 0 || $t148 + 8 > $__astroPHP_N) __oob($t148);
__st64($__astroPHP_M, $t148, $t149);
$t150 = $l2 + 112; if ($t150 < 0 || $t150 + 8 > $__astroPHP_N) __oob($t150);
$t151 = $l4 + 8; $t152 = unpack('P', $__astroPHP_M, $t150)[1]; if ($t151 < 0 || $t151 + 8 > $__astroPHP_N) __oob($t151);
__st64($__astroPHP_M, $t151, $t152);
$t153 = $l2 + 120; if ($t153 < 0 || $t153 + 8 > $__astroPHP_N) __oob($t153);
$t154 = $l4 + 16; $t155 = unpack('P', $__astroPHP_M, $t153)[1]; if ($t154 < 0 || $t154 + 8 > $__astroPHP_N) __oob($t154);
__st64($__astroPHP_M, $t154, $t155);
$t156 = $l1 + 553; $t157 = $l6; if ($t156 < 0 || $t156 + 1 > $__astroPHP_N) __oob($t156);
$__astroPHP_M[$t156] = chr($t157 & 255);
$t158 = $l1 + 548; if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
$l6 = unpack('V', $__astroPHP_M, $t158)[1];
$t159 = $l1 + 544; if ($t159 < 0 || $t159 + 4 > $__astroPHP_N) __oob($t159);
$l5 = unpack('V', $__astroPHP_M, $t159)[1];
$t160 = $l4 + 16; if ($t160 < 0 || $t160 + 8 > $__astroPHP_N) __oob($t160);
$t161 = $l2 + 120; $t162 = unpack('P', $__astroPHP_M, $t160)[1]; if ($t161 < 0 || $t161 + 8 > $__astroPHP_N) __oob($t161);
__st64($__astroPHP_M, $t161, $t162);
$t163 = $l4 + 8; if ($t163 < 0 || $t163 + 8 > $__astroPHP_N) __oob($t163);
$t164 = $l2 + 112; $t165 = unpack('P', $__astroPHP_M, $t163)[1]; if ($t164 < 0 || $t164 + 8 > $__astroPHP_N) __oob($t164);
__st64($__astroPHP_M, $t164, $t165);
do {
do {
$t166 = $l5 + 8; if ($t166 < 0 || $t166 + 4 > $__astroPHP_N) __oob($t166);
$l4 = unpack('V', $__astroPHP_M, $t166)[1];
$t167 = $l4 + 16; if ($t167 < 0 || $t167 + 4 > $__astroPHP_N) __oob($t167);
$l9 = unpack('V', $__astroPHP_M, $t167)[1];
$t168 = ($l9 >= 32);
if ($t168) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l9 = (($l9 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t169 = $l4; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
$t170 = ($l9 < (unpack('V', $__astroPHP_M, $t169)[1]));
if ($t170) { break 1; }
$t171 = $l4 + 16; $t172 = $l9; if ($t171 < 0 || $t171 + 4 > $__astroPHP_N) __oob($t171);
$__astroPHP_M[$t171] = chr($t172 & 255); $__astroPHP_M[$t171 + 1] = chr(($t172 >> 8) & 255); $__astroPHP_M[$t171 + 2] = chr(($t172 >> 16) & 255); $__astroPHP_M[$t171 + 3] = chr(($t172 >> 24) & 255);
$l1 = $l9;
} while (false);
$l4 = $l1;
$l1 = $l4;
do {
$t173 = $l4;
if ($t173) { break 1; }
$t174 = C1786::f1786($l5, 4, 32);
$l1 = $t174;
} while (false);
$l1 = $l1;
$t175 = ($l1 === 0);
if ($t175) { break 3; }
$t176 = $l1 + 4; $t177 = $l6; if ($t176 < 0 || $t176 + 4 > $__astroPHP_N) __oob($t176);
$__astroPHP_M[$t176] = chr($t177 & 255); $__astroPHP_M[$t176 + 1] = chr(($t177 >> 8) & 255); $__astroPHP_M[$t176 + 2] = chr(($t177 >> 16) & 255); $__astroPHP_M[$t176 + 3] = chr(($t177 >> 24) & 255);
$t178 = $l1; $t179 = $l3; if ($t178 < 0 || $t178 + 4 > $__astroPHP_N) __oob($t178);
$__astroPHP_M[$t178] = chr($t179 & 255); $__astroPHP_M[$t178 + 1] = chr(($t179 >> 8) & 255); $__astroPHP_M[$t178 + 2] = chr(($t179 >> 16) & 255); $__astroPHP_M[$t178 + 3] = chr(($t179 >> 24) & 255);
$t180 = $l1 + 24; $t181 = 4294967295; if ($t180 < 0 || $t180 + 8 > $__astroPHP_N) __oob($t180);
__st64($__astroPHP_M, $t180, $t181);
$t182 = $l2 + 112; if ($t182 < 0 || $t182 + 8 > $__astroPHP_N) __oob($t182);
$t183 = $l1 + 8; $t184 = unpack('P', $__astroPHP_M, $t182)[1]; if ($t183 < 0 || $t183 + 8 > $__astroPHP_N) __oob($t183);
__st64($__astroPHP_M, $t183, $t184);
$t185 = $l2 + 120; if ($t185 < 0 || $t185 + 8 > $__astroPHP_N) __oob($t185);
$t186 = $l1 + 16; $t187 = unpack('P', $__astroPHP_M, $t185)[1]; if ($t186 < 0 || $t186 + 8 > $__astroPHP_N) __oob($t186);
__st64($__astroPHP_M, $t186, $t187);
$l4 = 0;
$l1 = $l1;
break 4;
} while (false);
C647::f647($l2, $l1, $l3, $l5 & 1, 2, ($l2 + 76) & 0xFFFFFFFF, ($l2 + 60) & 0xFFFFFFFF);
$l4 = 1;
$t188 = $l2 + 4; if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
$l1 = unpack('V', $__astroPHP_M, $t188)[1];
break 3;
} while (false);
C647::f647(($l2 + 8) & 0xFFFFFFFF, $l1, $l3, $l5 & 1, 3, ($l2 + 76) & 0xFFFFFFFF, ($l2 + 60) & 0xFFFFFFFF);
$l4 = 1;
$t189 = $l2 + 12; if ($t189 < 0 || $t189 + 4 > $__astroPHP_N) __oob($t189);
$l1 = unpack('V', $__astroPHP_M, $t189)[1];
break 2;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t190 = $l0 + 4; $t191 = $l1; if ($t190 < 0 || $t190 + 4 > $__astroPHP_N) __oob($t190);
$__astroPHP_M[$t190] = chr($t191 & 255); $__astroPHP_M[$t190 + 1] = chr(($t191 >> 8) & 255); $__astroPHP_M[$t190 + 2] = chr(($t191 >> 16) & 255); $__astroPHP_M[$t190 + 3] = chr(($t191 >> 24) & 255);
$t192 = $l0; $t193 = $l4; if ($t192 < 0 || $t192 + 1 > $__astroPHP_N) __oob($t192);
$__astroPHP_M[$t192] = chr($t193 & 255);
$__astroPHP_G0 = ($l2 + 160) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
