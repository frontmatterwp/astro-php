<?php
namespace AstroPHP\Internal\Generated;
final class C679 {
public static function f679($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 128) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = C693::f693($l0);
$l3 = $t0;
$t1 = $l2 + 3; $t2 = $l3; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255);
$t3 = $l0 + 288; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$l16 = unpack('P', $__astroPHP_M, $t3)[1];
$l4 = ((__shru64($l16, 32)) & 0xFFFFFFFF);
$l5 = ($l16 & 0xFFFFFFFF);
do {
$t4 = $l0 + 296; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ((ord($__astroPHP_M[$t4])) === 109);
if ($t5) { break 1; }
C149::f149($l0, 109);
} while (false);
$t6 = $l0 + 292; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l0 + 548; $t8 = unpack('V', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
C151::f151(($l2 + 96) & 0xFFFFFFFF, $l0);
$t9 = $l2 + 96; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l16 = unpack('P', $__astroPHP_M, $t9)[1];
$t10 = $l2 + 104; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$t11 = $l0 + 296; $t12 = unpack('P', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
$t13 = $l0 + 288; $t14 = $l16; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l0 + 553; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l6 = ord($__astroPHP_M[$t15]);
$t16 = $l0 + 553; $t17 = 0; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255);
C164::f164(($l2 + 96) & 0xFFFFFFFF, $l0, 132, 100, $l5, $l4, ($l2 + 3) & 0xFFFFFFFF);
$t18 = $l0 + 553; $t19 = $l6; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255);
$t20 = $l2 + 96; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l7 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l2 + 100; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l6 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l2 + 104; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$l17 = unpack('P', $__astroPHP_M, $t22)[1];
do {
$t23 = $l0 + 296; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$t24 = ((ord($__astroPHP_M[$t23])) === 132);
if ($t24) { break 1; }
C149::f149($l0, 132);
} while (false);
$t25 = $l0 + 292; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = $l0 + 548; $t27 = unpack('V', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
C151::f151(($l2 + 96) & 0xFFFFFFFF, $l0);
$t28 = $l2 + 96; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$l16 = unpack('P', $__astroPHP_M, $t28)[1];
$t29 = $l2 + 104; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
$l18 = unpack('P', $__astroPHP_M, $t29)[1];
$t30 = $l0 + 296; $t31 = $l18; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
$t32 = $l0 + 288; $t33 = $l16; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
__st64($__astroPHP_M, $t32, $t33);
do {
do {
$t34 = (((($l18 & 0xFFFFFFFF)) & 255) !== 40);
if ($t34) { break 1; }
do {
$t35 = $l0 + 298; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$t36 = ((ord($__astroPHP_M[$t35])) !== 1);
if ($t36) { break 1; }
C150::f150($l0, ($l16 & 0xFFFFFFFF), ((__shru64($l16, 32)) & 0xFFFFFFFF));
} while (false);
$t37 = $l0 + 292; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = $l0 + 548; $t39 = unpack('V', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
C151::f151(($l2 + 96) & 0xFFFFFFFF, $l0);
$t40 = $l2 + 96; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
$l16 = unpack('P', $__astroPHP_M, $t40)[1];
$t41 = $l2 + 104; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
$l18 = unpack('P', $__astroPHP_M, $t41)[1];
$t42 = $l0 + 296; $t43 = $l18; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
$t44 = $l0 + 288; $t45 = $l16; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
__st64($__astroPHP_M, $t44, $t45);
do {
$l5 = ($l18 & 0xFFFFFFFF);
$l4 = $l5 & 255;
$t46 = ((($l4 + 4294967207) & 0xFFFFFFFF) < 3);
if ($t46) { break 1; }
$t47 = ((($l4 + 4294967136) & 0xFFFFFFFF) < 2);
if ($t47) { break 1; }
$t48 = (((($l5 + 107) & 0xFFFFFFFF) & 255) > 10);
if ($t48) { break 2; }
} while (false);
C235::f235(($l2 + 64) & 0xFFFFFFFF, $l0);
$t49 = $l2 + 92; if ($t49 < 0 || $t49 + 1 > $__astroPHP_N) __oob($t49);
$l4 = ord($__astroPHP_M[$t49]);
C669::f669(($l2 + 4) & 0xFFFFFFFF, $l0);
$l4 = $l4;
break 2;
} while (false);
$t50 = $l2 + 32; $t51 = 2; if ($t50 < 0 || $t50 + 1 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255);
$l4 = 2;
} while (false);
do {
$l8 = $l4;
$t52 = (($l8 & 255) !== 2);
if ($t52) { break 1; }
$t53 = ($l6 === 0);
if ($t53) { break 1; }
$l9 = __mul32($l6, 88);
$l10 = ($l0 + 320) & 0xFFFFFFFF;
$l11 = $l10;
$l4 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
$l12 = $l4;
$l4 = ($l7 + $l12) & 0xFFFFFFFF;
$l5 = ($l4 + 8) & 0xFFFFFFFF;
$t54 = $l5; if ($t54 < 0 || $t54 + 1 > $__astroPHP_N) __oob($t54);
$t55 = ord($__astroPHP_M[$t54]);
if ($t55 === 0) { break 3; } elseif ($t55 === 1) { break 1; } elseif ($t55 === 2) { break 2; } else { break 3; }
} while (false);
C1867::f1867(1078912, 40, 1080460);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C694::f694(($l2 + 36) & 0xFFFFFFFF, $l5);
$t56 = $l2 + 44; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l5 = unpack('V', $__astroPHP_M, $t56)[1];
$t57 = $l2 + 40; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l13 = unpack('V', $__astroPHP_M, $t57)[1];
C694::f694(($l2 + 96) & 0xFFFFFFFF, ($l4 + 44) & 0xFFFFFFFF);
$t58 = $l2 + 100; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$t59 = $l2 + 104; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$t60 = (($l4 + 12) & 0xFFFFFFFF); if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = (($l4 + 16) & 0xFFFFFFFF); if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = C695::f695($l13, $l5, unpack('V', $__astroPHP_M, $t58)[1], unpack('V', $__astroPHP_M, $t59)[1], unpack('V', $__astroPHP_M, $t60)[1], unpack('V', $__astroPHP_M, $t61)[1]);
$l5 = $t62;
do {
$t63 = $l0 + 328; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l4 = unpack('V', $__astroPHP_M, $t63)[1];
$t64 = $l0 + 320; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = ($l4 !== (unpack('V', $__astroPHP_M, $t64)[1]));
if ($t65) { break 1; }
C201::f201($l11);
} while (false);
$t66 = $l0 + 324; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$t67 = (((unpack('V', $__astroPHP_M, $t66)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t68 = $l5; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l0 + 328; $t70 = ($l4 + 1) & 0xFFFFFFFF; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
C132::f132(($l2 + 96) & 0xFFFFFFFF);
C106::f106(($l2 + 96) & 0xFFFFFFFF);
C132::f132(($l2 + 36) & 0xFFFFFFFF);
C106::f106(($l2 + 36) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
$l13 = ($l4 + 20) & 0xFFFFFFFF;
$t71 = $l13; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = (($l4 + 24) & 0xFFFFFFFF); if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = C286::f286(unpack('V', $__astroPHP_M, $t71)[1], unpack('V', $__astroPHP_M, $t72)[1]);
$l14 = $t73;
$t74 = C212::f212($l14);
$t75 = $t74;
if ($t75) { break 1; }
$l14 = (($l14 & 255) + 4294967216) & 0xFFFFFFFF;
$t76 = ($l14 > 7);
if ($t76) { break 2; }
$t77 = ($l14 === 2);
if ($t77) { break 2; }
} while (false);
C694::f694(($l2 + 36) & 0xFFFFFFFF, $l5);
$t78 = $l2 + 44; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$l14 = unpack('V', $__astroPHP_M, $t78)[1];
$t79 = $l2 + 40; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l15 = unpack('V', $__astroPHP_M, $t79)[1];
C694::f694(($l2 + 96) & 0xFFFFFFFF, ($l4 + 44) & 0xFFFFFFFF);
$t80 = $l2 + 100; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$t81 = $l2 + 104; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$t82 = (($l4 + 12) & 0xFFFFFFFF); if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$t83 = (($l4 + 16) & 0xFFFFFFFF); if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$t84 = C696::f696($l15, $l14, unpack('V', $__astroPHP_M, $t80)[1], unpack('V', $__astroPHP_M, $t81)[1], unpack('V', $__astroPHP_M, $t82)[1], unpack('V', $__astroPHP_M, $t83)[1]);
$l15 = $t84;
do {
$t85 = $l0 + 328; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l14 = unpack('V', $__astroPHP_M, $t85)[1];
$t86 = $l0 + 320; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$t87 = ($l14 !== (unpack('V', $__astroPHP_M, $t86)[1]));
if ($t87) { break 1; }
C201::f201($l10);
} while (false);
$t88 = $l0 + 324; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$t89 = (((unpack('V', $__astroPHP_M, $t88)[1]) + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t90 = $l15; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l0 + 328; $t92 = ($l14 + 1) & 0xFFFFFFFF; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
C132::f132(($l2 + 96) & 0xFFFFFFFF);
C106::f106(($l2 + 96) & 0xFFFFFFFF);
C132::f132(($l2 + 36) & 0xFFFFFFFF);
C106::f106(($l2 + 36) & 0xFFFFFFFF);
} while (false);
$t93 = $l5; $t94 = 1; if ($t93 < 0 || $t93 + 1 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255);
$t95 = $l13 + 8; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$l5 = unpack('V', $__astroPHP_M, $t95)[1];
$t96 = $l13; if ($t96 < 0 || $t96 + 8 > $__astroPHP_N) __oob($t96);
$t97 = $l13; $t98 = unpack('P', $__astroPHP_M, $t96)[1]; if ($t97 < 0 || $t97 + 8 > $__astroPHP_N) __oob($t97);
__st64($__astroPHP_M, $t97, $t98);
$t99 = (($l4 + 28) & 0xFFFFFFFF); $t100 = $l5; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$l5 = ($l4 + 12) & 0xFFFFFFFF;
$t101 = $l5; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$t102 = $l5; $t103 = unpack('V', $__astroPHP_M, $t101)[1]; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroPHP_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroPHP_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = (($l4 + 32) & 0xFFFFFFFF); $t105 = 4294967295; if ($t104 < 0 || $t104 + 8 > $__astroPHP_N) __oob($t104);
__st64($__astroPHP_M, $t104, $t105);
} while (false);
$l5 = ($l12 + 88) & 0xFFFFFFFF;
$l4 = $l5;
$t106 = ($l9 !== $l5);
if ($t106) { continue 1; }
break;
}
} while (false);
C480::f480($l0);
$t107 = $l0 + 544; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$l5 = unpack('V', $__astroPHP_M, $t107)[1];
$t108 = $l0 + 548; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$l12 = unpack('V', $__astroPHP_M, $t108)[1];
$t109 = $l2 + 88; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$t110 = $l2 + 120; $t111 = unpack('V', $__astroPHP_M, $t109)[1]; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l2 + 80; if ($t112 < 0 || $t112 + 8 > $__astroPHP_N) __oob($t112);
$t113 = $l2 + 112; $t114 = unpack('P', $__astroPHP_M, $t112)[1]; if ($t113 < 0 || $t113 + 8 > $__astroPHP_N) __oob($t113);
__st64($__astroPHP_M, $t113, $t114);
$t115 = $l2 + 72; if ($t115 < 0 || $t115 + 8 > $__astroPHP_N) __oob($t115);
$t116 = $l2 + 104; $t117 = unpack('P', $__astroPHP_M, $t115)[1]; if ($t116 < 0 || $t116 + 8 > $__astroPHP_N) __oob($t116);
__st64($__astroPHP_M, $t116, $t117);
$t118 = $l2 + 64; if ($t118 < 0 || $t118 + 8 > $__astroPHP_N) __oob($t118);
$t119 = $l2 + 96; $t120 = unpack('P', $__astroPHP_M, $t118)[1]; if ($t119 < 0 || $t119 + 8 > $__astroPHP_N) __oob($t119);
__st64($__astroPHP_M, $t119, $t120);
$l4 = 0;
do {
do {
$t121 = $l2 + 32; if ($t121 < 0 || $t121 + 1 > $__astroPHP_N) __oob($t121);
$t122 = ((ord($__astroPHP_M[$t121])) === 2);
if ($t122) { break 1; }
do {
do {
$t123 = $l5 + 8; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$l9 = unpack('V', $__astroPHP_M, $t123)[1];
$t124 = $l9 + 16; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$l13 = unpack('V', $__astroPHP_M, $t124)[1];
$t125 = ($l13 >= 32);
if ($t125) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$l13 = (($l13 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t126 = $l9; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$t127 = ($l13 < (unpack('V', $__astroPHP_M, $t126)[1]));
if ($t127) { break 1; }
$t128 = $l9 + 16; $t129 = $l13; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$__astroPHP_M[$t128] = chr($t129 & 255); $__astroPHP_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroPHP_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroPHP_M[$t128 + 3] = chr(($t129 >> 24) & 255);
$l4 = $l13;
} while (false);
$l9 = $l4;
$l4 = $l9;
do {
$t130 = $l9;
if ($t130) { break 1; }
$t131 = C1786::f1786($l5, 4, 32);
$l4 = $t131;
} while (false);
$l4 = $l4;
$t132 = ($l4 === 0);
if ($t132) { break 2; }
$t133 = $l2 + 28; if ($t133 < 0 || $t133 + 8 > $__astroPHP_N) __oob($t133);
$t134 = $l4 + 24; $t135 = unpack('P', $__astroPHP_M, $t133)[1]; if ($t134 < 0 || $t134 + 8 > $__astroPHP_N) __oob($t134);
__st64($__astroPHP_M, $t134, $t135);
$t136 = $l2 + 20; if ($t136 < 0 || $t136 + 8 > $__astroPHP_N) __oob($t136);
$t137 = $l4 + 16; $t138 = unpack('P', $__astroPHP_M, $t136)[1]; if ($t137 < 0 || $t137 + 8 > $__astroPHP_N) __oob($t137);
__st64($__astroPHP_M, $t137, $t138);
$t139 = $l2 + 12; if ($t139 < 0 || $t139 + 8 > $__astroPHP_N) __oob($t139);
$t140 = $l4 + 8; $t141 = unpack('P', $__astroPHP_M, $t139)[1]; if ($t140 < 0 || $t140 + 8 > $__astroPHP_N) __oob($t140);
__st64($__astroPHP_M, $t140, $t141);
$t142 = $l2 + 4; if ($t142 < 0 || $t142 + 8 > $__astroPHP_N) __oob($t142);
$t143 = $l4; $t144 = unpack('P', $__astroPHP_M, $t142)[1]; if ($t143 < 0 || $t143 + 8 > $__astroPHP_N) __oob($t143);
__st64($__astroPHP_M, $t143, $t144);
$l4 = $l4;
} while (false);
$l13 = $l4;
do {
do {
$t145 = $l5 + 8; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$l9 = unpack('V', $__astroPHP_M, $t145)[1];
$t146 = $l9 + 16; if ($t146 < 0 || $t146 + 4 > $__astroPHP_N) __oob($t146);
$l11 = unpack('V', $__astroPHP_M, $t146)[1];
$t147 = ($l11 >= 76);
if ($t147) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$l11 = (($l11 + 4294967220) & 0xFFFFFFFF) & 4294967292;
$t148 = $l9; if ($t148 < 0 || $t148 + 4 > $__astroPHP_N) __oob($t148);
$t149 = ($l11 < (unpack('V', $__astroPHP_M, $t148)[1]));
if ($t149) { break 1; }
$t150 = $l9 + 16; $t151 = $l11; if ($t150 < 0 || $t150 + 4 > $__astroPHP_N) __oob($t150);
$__astroPHP_M[$t150] = chr($t151 & 255); $__astroPHP_M[$t150 + 1] = chr(($t151 >> 8) & 255); $__astroPHP_M[$t150 + 2] = chr(($t151 >> 16) & 255); $__astroPHP_M[$t150 + 3] = chr(($t151 >> 24) & 255);
$l4 = $l11;
} while (false);
$l9 = $l4;
$l4 = $l9;
do {
$t152 = $l9;
if ($t152) { break 1; }
$t153 = C1786::f1786($l5, 4, 76);
$l4 = $t153;
} while (false);
$l4 = $l4;
$t154 = ($l4 === 0);
if ($t154) { break 1; }
$t155 = $l4 + 4; $t156 = $l12; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$__astroPHP_M[$t155] = chr($t156 & 255); $__astroPHP_M[$t155 + 1] = chr(($t156 >> 8) & 255); $__astroPHP_M[$t155 + 2] = chr(($t156 >> 16) & 255); $__astroPHP_M[$t155 + 3] = chr(($t156 >> 24) & 255);
$t157 = $l4; $t158 = $l1; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$__astroPHP_M[$t157] = chr($t158 & 255); $__astroPHP_M[$t157 + 1] = chr(($t158 >> 8) & 255); $__astroPHP_M[$t157 + 2] = chr(($t158 >> 16) & 255); $__astroPHP_M[$t157 + 3] = chr(($t158 >> 24) & 255);
$t159 = $l4 + 12; $t160 = 0; if ($t159 < 0 || $t159 + 4 > $__astroPHP_N) __oob($t159);
$__astroPHP_M[$t159] = chr($t160 & 255); $__astroPHP_M[$t159 + 1] = chr(($t160 >> 8) & 255); $__astroPHP_M[$t159 + 2] = chr(($t160 >> 16) & 255); $__astroPHP_M[$t159 + 3] = chr(($t160 >> 24) & 255);
$t161 = $l4 + 8; $t162 = 31; if ($t161 < 0 || $t161 + 1 > $__astroPHP_N) __oob($t161);
$__astroPHP_M[$t161] = chr($t162 & 255);
$t163 = $l4 + 20; $t164 = $l6; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$__astroPHP_M[$t163] = chr($t164 & 255); $__astroPHP_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroPHP_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroPHP_M[$t163 + 3] = chr(($t164 >> 24) & 255);
$t165 = $l4 + 16; $t166 = $l7; if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$__astroPHP_M[$t165] = chr($t166 & 255); $__astroPHP_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroPHP_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroPHP_M[$t165 + 3] = chr(($t166 >> 24) & 255);
$t167 = $l4 + 24; $t168 = $l17; if ($t167 < 0 || $t167 + 8 > $__astroPHP_N) __oob($t167);
__st64($__astroPHP_M, $t167, $t168);
$t169 = $l4 + 60; $t170 = $l8; if ($t169 < 0 || $t169 + 1 > $__astroPHP_N) __oob($t169);
$__astroPHP_M[$t169] = chr($t170 & 255);
$t171 = $l2 + 96; if ($t171 < 0 || $t171 + 8 > $__astroPHP_N) __oob($t171);
$t172 = $l4 + 32; $t173 = unpack('P', $__astroPHP_M, $t171)[1]; if ($t172 < 0 || $t172 + 8 > $__astroPHP_N) __oob($t172);
__st64($__astroPHP_M, $t172, $t173);
$t174 = $l2 + 104; if ($t174 < 0 || $t174 + 8 > $__astroPHP_N) __oob($t174);
$t175 = $l4 + 40; $t176 = unpack('P', $__astroPHP_M, $t174)[1]; if ($t175 < 0 || $t175 + 8 > $__astroPHP_N) __oob($t175);
__st64($__astroPHP_M, $t175, $t176);
$t177 = $l2 + 112; if ($t177 < 0 || $t177 + 8 > $__astroPHP_N) __oob($t177);
$t178 = $l4 + 48; $t179 = unpack('P', $__astroPHP_M, $t177)[1]; if ($t178 < 0 || $t178 + 8 > $__astroPHP_N) __oob($t178);
__st64($__astroPHP_M, $t178, $t179);
$t180 = $l2 + 120; if ($t180 < 0 || $t180 + 4 > $__astroPHP_N) __oob($t180);
$t181 = $l4 + 56; $t182 = unpack('V', $__astroPHP_M, $t180)[1]; if ($t181 < 0 || $t181 + 4 > $__astroPHP_N) __oob($t181);
$__astroPHP_M[$t181] = chr($t182 & 255); $__astroPHP_M[$t181 + 1] = chr(($t182 >> 8) & 255); $__astroPHP_M[$t181 + 2] = chr(($t182 >> 16) & 255); $__astroPHP_M[$t181 + 3] = chr(($t182 >> 24) & 255);
$l5 = ($l2 + 93) & 0xFFFFFFFF;
$t183 = $l5; if ($t183 < 0 || $t183 + 2 > $__astroPHP_N) __oob($t183);
$t184 = $l4 + 61; $t185 = (ord($__astroPHP_M[$t183]) | (ord($__astroPHP_M[$t183 + 1]) << 8)); if ($t184 < 0 || $t184 + 2 > $__astroPHP_N) __oob($t184);
$__astroPHP_M[$t184] = chr($t185 & 255); $__astroPHP_M[$t184 + 1] = chr(($t185 >> 8) & 255);
$t186 = $l5 + 2; if ($t186 < 0 || $t186 + 1 > $__astroPHP_N) __oob($t186);
$t187 = $l4 + 63; $t188 = ord($__astroPHP_M[$t186]); if ($t187 < 0 || $t187 + 1 > $__astroPHP_N) __oob($t187);
$__astroPHP_M[$t187] = chr($t188 & 255);
$t189 = $l4 + 72; $t190 = $l3; if ($t189 < 0 || $t189 + 1 > $__astroPHP_N) __oob($t189);
$__astroPHP_M[$t189] = chr($t190 & 255);
$t191 = $l4 + 68; $t192 = 4294967295; if ($t191 < 0 || $t191 + 4 > $__astroPHP_N) __oob($t191);
$__astroPHP_M[$t191] = chr($t192 & 255); $__astroPHP_M[$t191 + 1] = chr(($t192 >> 8) & 255); $__astroPHP_M[$t191 + 2] = chr(($t192 >> 16) & 255); $__astroPHP_M[$t191 + 3] = chr(($t192 >> 24) & 255);
$t193 = $l4 + 64; $t194 = $l13; if ($t193 < 0 || $t193 + 4 > $__astroPHP_N) __oob($t193);
$__astroPHP_M[$t193] = chr($t194 & 255); $__astroPHP_M[$t193 + 1] = chr(($t194 >> 8) & 255); $__astroPHP_M[$t193 + 2] = chr(($t194 >> 16) & 255); $__astroPHP_M[$t193 + 3] = chr(($t194 >> 24) & 255);
do {
$t195 = $l0 + 553; if ($t195 < 0 || $t195 + 1 > $__astroPHP_N) __oob($t195);
$t196 = (__s32((__s8_32(ord($__astroPHP_M[$t195])))) >= __s32(0));
if ($t196) { break 1; }
C445::f445(($l0 + 360) & 0xFFFFFFFF, $l4);
} while (false);
$__astroPHP_G0 = ($l2 + 128) & 0xFFFFFFFF;
$s0 = $l4;
return $s0;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
