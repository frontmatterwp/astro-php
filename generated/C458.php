<?php
namespace AstroPHP\Internal\Generated;
final class C458 {
public static function f458($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l2 + 24; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2 + 16; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l2 + 28; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$t7 = $l1 + 296; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l3 = ord($__astroPHP_M[$t7]);
$t8 = ($l3 + 4294967166) & 0xFFFFFFFF;
if ($t8 === 0) { break 4; } elseif ($t8 === 1) { break 2; } elseif ($t8 === 2) { break 2; } elseif ($t8 === 3) { break 2; } elseif ($t8 === 4) { break 2; } elseif ($t8 === 5) { break 2; } elseif ($t8 === 6) { break 2; } elseif ($t8 === 7) { break 2; } elseif ($t8 === 8) { break 2; } elseif ($t8 === 9) { break 2; } elseif ($t8 === 10) { break 2; } elseif ($t8 === 11) { break 4; } else { break 1; }
} while (false);
$t9 = ($l3 === 0);
if ($t9) { break 3; }
$t10 = ($l3 === 107);
if ($t10) { break 3; }
} while (false);
$t11 = $l1 + 312; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = unpack('V', $__astroPHP_M, $t11)[1];
if ($t12) { break 2; }
do {
do {
do {
$t13 = ($l3 === 1);
if ($t13) { break 1; }
$t14 = ($l3 === 109);
if ($t14) { break 2; }
$t15 = ($l3 === 160);
if ($t15) { break 1; }
$t16 = C908::f908($l1);
$l3 = $t16;
$l4 = 0;
break 3;
} while (false);
do {
do {
$t17 = $l1 + 160; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l3 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l3;
if ($t18) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t19 = $l1 + 160; $t20 = $l3; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l1 + 156; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = (((unpack('V', $__astroPHP_M, $t21)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l3 = unpack('V', $__astroPHP_M, $t22)[1];
} while (false);
$l3 = $l3;
$t23 = $l2 + 48; $t24 = $l3; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
do {
$t25 = ($l3 === 0);
if ($t25) { break 1; }
C208::f208(($l2 + 48) & 0xFFFFFFFF);
} while (false);
$t26 = C908::f908($l1);
$l3 = $t26;
$l4 = 0;
break 2;
} while (false);
$t27 = $l1 + 72; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$t28 = $l2 + 56; $t29 = unpack('P', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
$t30 = $l1 + 64; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
$t31 = $l2 + 48; $t32 = unpack('P', $__astroPHP_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
__st64($__astroPHP_M, $t31, $t32);
$t33 = $l1 + 56; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = $l2 + 76; $t35 = unpack('V', $__astroPHP_M, $t33)[1]; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l1 + 206; if ($t36 < 0 || $t36 + 2 > $__astroPHP_N) __oob($t36);
$t37 = $l2 + 84; $t38 = (ord($__astroPHP_M[$t36]) | (ord($__astroPHP_M[$t36 + 1]) << 8)); if ($t37 < 0 || $t37 + 2 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255);
$t39 = $l1 + 36; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = $l2 + 80; $t41 = unpack('V', $__astroPHP_M, $t39)[1]; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l1 + 160; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l3 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = $l2 + 68; $t44 = $l3; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l2 + 64; $t46 = ($l3) ? 2147483649 : 2147483648; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
C151::f151(($l2 + 32) & 0xFFFFFFFF, $l1);
C207::f207($l1, ($l2 + 48) & 0xFFFFFFFF);
do {
do {
do {
do {
$t47 = $l2 + 40; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$t48 = ((ord($__astroPHP_M[$t47])) === 132);
if ($t48) { break 1; }
$t49 = $l1 + 72; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$t50 = $l2 + 56; $t51 = unpack('P', $__astroPHP_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
__st64($__astroPHP_M, $t50, $t51);
$t52 = $l1 + 64; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
$t53 = $l2 + 48; $t54 = unpack('P', $__astroPHP_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
__st64($__astroPHP_M, $t53, $t54);
$t55 = $l1 + 56; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$t56 = $l2 + 76; $t57 = unpack('V', $__astroPHP_M, $t55)[1]; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l1 + 206; if ($t58 < 0 || $t58 + 2 > $__astroPHP_N) __oob($t58);
$t59 = $l2 + 84; $t60 = (ord($__astroPHP_M[$t58]) | (ord($__astroPHP_M[$t58 + 1]) << 8)); if ($t59 < 0 || $t59 + 2 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255);
$t61 = $l1 + 36; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = $l2 + 80; $t63 = unpack('V', $__astroPHP_M, $t61)[1]; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l1 + 160; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l3 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = $l2 + 68; $t66 = $l3; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l2 + 64; $t68 = ($l3) ? 2147483649 : 2147483648; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
C151::f151(($l2 + 32) & 0xFFFFFFFF, $l1);
C207::f207($l1, ($l2 + 48) & 0xFFFFFFFF);
$t69 = $l2 + 40; if ($t69 < 0 || $t69 + 1 > $__astroPHP_N) __oob($t69);
$t70 = ((ord($__astroPHP_M[$t69])) === 102);
if ($t70) { break 2; }
$t71 = C917::f917($l1);
$l3 = $t71;
$t72 = ($l3 === 0);
if ($t72) { break 4; }
$t73 = $l2 + 20; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$t74 = $l2 + 24; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l4 = unpack('V', $__astroPHP_M, $t74)[1];
$t75 = ((unpack('V', $__astroPHP_M, $t73)[1]) !== $l4);
if ($t75) { break 3; }
$t76 = C153::f153(($l2 + 16) & 0xFFFFFFFF, $l4, 1);
$l4 = $t76 & 255;
$t77 = ($l4 === 2);
if ($t77) { break 3; }
C1790::f1790($l4 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t78 = $l1 + 296; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
$t79 = (((((((unpack('P', $__astroPHP_M, $t78)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t79) { break 1; }
$t80 = $l1 + 298; if ($t80 < 0 || $t80 + 1 > $__astroPHP_N) __oob($t80);
$t81 = (((ord($__astroPHP_M[$t80])) & 1) === 0);
if ($t81) { break 1; }
$t82 = $l1 + 288; if ($t82 < 0 || $t82 + 8 > $__astroPHP_N) __oob($t82);
$l11 = unpack('P', $__astroPHP_M, $t82)[1];
C150::f150($l1, ($l11 & 0xFFFFFFFF), ((__shru64($l11, 32)) & 0xFFFFFFFF));
} while (false);
$t83 = $l1 + 292; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$t84 = $l1 + 548; $t85 = unpack('V', $__astroPHP_M, $t83)[1]; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255); $__astroPHP_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroPHP_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroPHP_M[$t84 + 3] = chr(($t85 >> 24) & 255);
C151::f151(($l2 + 48) & 0xFFFFFFFF, $l1);
$t86 = $l2 + 48; if ($t86 < 0 || $t86 + 8 > $__astroPHP_N) __oob($t86);
$l11 = unpack('P', $__astroPHP_M, $t86)[1];
$t87 = $l2 + 56; if ($t87 < 0 || $t87 + 8 > $__astroPHP_N) __oob($t87);
$l12 = unpack('P', $__astroPHP_M, $t87)[1];
$t88 = $l1 + 296; $t89 = $l12; if ($t88 < 0 || $t88 + 8 > $__astroPHP_N) __oob($t88);
__st64($__astroPHP_M, $t88, $t89);
$t90 = $l1 + 288; $t91 = $l11; if ($t90 < 0 || $t90 + 8 > $__astroPHP_N) __oob($t90);
__st64($__astroPHP_M, $t90, $t91);
do {
$t92 = (((((($l12 & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t92) { break 1; }
$t93 = $l1 + 298; if ($t93 < 0 || $t93 + 1 > $__astroPHP_N) __oob($t93);
$t94 = (((ord($__astroPHP_M[$t93])) & 1) === 0);
if ($t94) { break 1; }
C150::f150($l1, ($l11 & 0xFFFFFFFF), ((__shru64($l11, 32)) & 0xFFFFFFFF));
} while (false);
$t95 = $l1 + 292; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$t96 = $l1 + 548; $t97 = unpack('V', $__astroPHP_M, $t95)[1]; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
C151::f151(($l2 + 48) & 0xFFFFFFFF, $l1);
$t98 = $l2 + 48; if ($t98 < 0 || $t98 + 8 > $__astroPHP_N) __oob($t98);
$l11 = unpack('P', $__astroPHP_M, $t98)[1];
$t99 = $l2 + 56; if ($t99 < 0 || $t99 + 8 > $__astroPHP_N) __oob($t99);
$t100 = $l1 + 296; $t101 = unpack('P', $__astroPHP_M, $t99)[1]; if ($t100 < 0 || $t100 + 8 > $__astroPHP_N) __oob($t100);
__st64($__astroPHP_M, $t100, $t101);
$t102 = $l1 + 288; $t103 = $l11; if ($t102 < 0 || $t102 + 8 > $__astroPHP_N) __oob($t102);
__st64($__astroPHP_M, $t102, $t103);
continue 5;
} while (false);
$t104 = $l1 + 288; if ($t104 < 0 || $t104 + 8 > $__astroPHP_N) __oob($t104);
$l11 = unpack('P', $__astroPHP_M, $t104)[1];
$l4 = ($l11 & 0xFFFFFFFF);
do {
$t105 = $l1 + 296; if ($t105 < 0 || $t105 + 8 > $__astroPHP_N) __oob($t105);
$t106 = (((((((unpack('P', $__astroPHP_M, $t105)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t106) { break 1; }
$t107 = $l1 + 298; if ($t107 < 0 || $t107 + 1 > $__astroPHP_N) __oob($t107);
$t108 = (((ord($__astroPHP_M[$t107])) & 1) === 0);
if ($t108) { break 1; }
C150::f150($l1, $l4, ((__shru64($l11, 32)) & 0xFFFFFFFF));
} while (false);
$t109 = $l1 + 292; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$t110 = $l1 + 548; $t111 = unpack('V', $__astroPHP_M, $t109)[1]; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
C151::f151(($l2 + 48) & 0xFFFFFFFF, $l1);
$t112 = $l2 + 48; if ($t112 < 0 || $t112 + 8 > $__astroPHP_N) __oob($t112);
$l11 = unpack('P', $__astroPHP_M, $t112)[1];
$t113 = $l2 + 56; if ($t113 < 0 || $t113 + 8 > $__astroPHP_N) __oob($t113);
$l12 = unpack('P', $__astroPHP_M, $t113)[1];
$t114 = $l1 + 296; $t115 = $l12; if ($t114 < 0 || $t114 + 8 > $__astroPHP_N) __oob($t114);
__st64($__astroPHP_M, $t114, $t115);
$t116 = $l1 + 288; $t117 = $l11; if ($t116 < 0 || $t116 + 8 > $__astroPHP_N) __oob($t116);
__st64($__astroPHP_M, $t116, $t117);
do {
$t118 = (((($l12 & 0xFFFFFFFF)) & 255) === 102);
if ($t118) { break 1; }
C149::f149($l1, 102);
} while (false);
$t119 = $l1 + 292; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$t120 = $l1 + 548; $t121 = unpack('V', $__astroPHP_M, $t119)[1]; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255); $__astroPHP_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroPHP_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroPHP_M[$t120 + 3] = chr(($t121 >> 24) & 255);
C151::f151(($l2 + 48) & 0xFFFFFFFF, $l1);
$t122 = $l2 + 48; if ($t122 < 0 || $t122 + 8 > $__astroPHP_N) __oob($t122);
$l11 = unpack('P', $__astroPHP_M, $t122)[1];
$t123 = $l2 + 56; if ($t123 < 0 || $t123 + 8 > $__astroPHP_N) __oob($t123);
$t124 = $l1 + 296; $t125 = unpack('P', $__astroPHP_M, $t123)[1]; if ($t124 < 0 || $t124 + 8 > $__astroPHP_N) __oob($t124);
__st64($__astroPHP_M, $t124, $t125);
$t126 = $l1 + 288; $t127 = $l11; if ($t126 < 0 || $t126 + 8 > $__astroPHP_N) __oob($t126);
__st64($__astroPHP_M, $t126, $t127);
C451::f451(($l2 + 8) & 0xFFFFFFFF, $l1);
$t128 = $l2 + 12; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$l5 = unpack('V', $__astroPHP_M, $t128)[1];
$t129 = $l2 + 8; if ($t129 < 0 || $t129 + 1 > $__astroPHP_N) __oob($t129);
$l6 = ord($__astroPHP_M[$t129]);
do {
$t130 = $l1 + 296; if ($t130 < 0 || $t130 + 1 > $__astroPHP_N) __oob($t130);
$t131 = ((ord($__astroPHP_M[$t130])) === 132);
if ($t131) { break 1; }
C149::f149($l1, 132);
} while (false);
$t132 = $l1 + 292; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$t133 = $l1 + 548; $t134 = unpack('V', $__astroPHP_M, $t132)[1]; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$__astroPHP_M[$t133] = chr($t134 & 255); $__astroPHP_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroPHP_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroPHP_M[$t133 + 3] = chr(($t134 >> 24) & 255);
C151::f151(($l2 + 48) & 0xFFFFFFFF, $l1);
$t135 = $l2 + 48; if ($t135 < 0 || $t135 + 8 > $__astroPHP_N) __oob($t135);
$l11 = unpack('P', $__astroPHP_M, $t135)[1];
$t136 = $l2 + 56; if ($t136 < 0 || $t136 + 8 > $__astroPHP_N) __oob($t136);
$t137 = $l1 + 296; $t138 = unpack('P', $__astroPHP_M, $t136)[1]; if ($t137 < 0 || $t137 + 8 > $__astroPHP_N) __oob($t137);
__st64($__astroPHP_M, $t137, $t138);
$t139 = $l1 + 288; $t140 = $l11; if ($t139 < 0 || $t139 + 8 > $__astroPHP_N) __oob($t139);
__st64($__astroPHP_M, $t139, $t140);
$t141 = $l1 + 548; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$l7 = unpack('V', $__astroPHP_M, $t141)[1];
do {
do {
$t142 = $l1 + 544; if ($t142 < 0 || $t142 + 4 > $__astroPHP_N) __oob($t142);
$l8 = unpack('V', $__astroPHP_M, $t142)[1];
$t143 = $l8 + 8; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$l9 = unpack('V', $__astroPHP_M, $t143)[1];
$t144 = $l9 + 16; if ($t144 < 0 || $t144 + 4 > $__astroPHP_N) __oob($t144);
$l10 = unpack('V', $__astroPHP_M, $t144)[1];
$t145 = ($l10 >= 20);
if ($t145) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l3 = 0;
$l10 = (($l10 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t146 = $l9; if ($t146 < 0 || $t146 + 4 > $__astroPHP_N) __oob($t146);
$t147 = ($l10 < (unpack('V', $__astroPHP_M, $t146)[1]));
if ($t147) { break 1; }
$t148 = $l9 + 16; $t149 = $l10; if ($t148 < 0 || $t148 + 4 > $__astroPHP_N) __oob($t148);
$__astroPHP_M[$t148] = chr($t149 & 255); $__astroPHP_M[$t148 + 1] = chr(($t149 >> 8) & 255); $__astroPHP_M[$t148 + 2] = chr(($t149 >> 16) & 255); $__astroPHP_M[$t148 + 3] = chr(($t149 >> 24) & 255);
$l3 = $l10;
} while (false);
$l9 = $l3;
$l3 = $l9;
do {
$t150 = $l9;
if ($t150) { break 1; }
$t151 = C1786::f1786($l8, 4, 20);
$l3 = $t151;
} while (false);
$l3 = $l3;
$t152 = ($l3 === 0);
if ($t152) { break 6; }
$t153 = $l3 + 16; $t154 = 4294967295; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$__astroPHP_M[$t153] = chr($t154 & 255); $__astroPHP_M[$t153 + 1] = chr(($t154 >> 8) & 255); $__astroPHP_M[$t153 + 2] = chr(($t154 >> 16) & 255); $__astroPHP_M[$t153 + 3] = chr(($t154 >> 24) & 255);
$t155 = $l3 + 12; $t156 = $l5; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$__astroPHP_M[$t155] = chr($t156 & 255); $__astroPHP_M[$t155 + 1] = chr(($t156 >> 8) & 255); $__astroPHP_M[$t155 + 2] = chr(($t156 >> 16) & 255); $__astroPHP_M[$t155 + 3] = chr(($t156 >> 24) & 255);
$t157 = $l3 + 8; $t158 = $l6; if ($t157 < 0 || $t157 + 1 > $__astroPHP_N) __oob($t157);
$__astroPHP_M[$t157] = chr($t158 & 255);
$t159 = $l3 + 4; $t160 = $l7; if ($t159 < 0 || $t159 + 4 > $__astroPHP_N) __oob($t159);
$__astroPHP_M[$t159] = chr($t160 & 255); $__astroPHP_M[$t159 + 1] = chr(($t160 >> 8) & 255); $__astroPHP_M[$t159 + 2] = chr(($t160 >> 16) & 255); $__astroPHP_M[$t159 + 3] = chr(($t160 >> 24) & 255);
$t161 = $l3; $t162 = $l4; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$__astroPHP_M[$t161] = chr($t162 & 255); $__astroPHP_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroPHP_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroPHP_M[$t161 + 3] = chr(($t162 >> 24) & 255);
$l3 = $l3;
$l4 = 1;
break 3;
} while (false);
$t163 = $l2 + 16; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$t164 = $l2 + 20; if ($t164 < 0 || $t164 + 4 > $__astroPHP_N) __oob($t164);
$l4 = unpack('V', $__astroPHP_M, $t164)[1];
$l9 = ((unpack('V', $__astroPHP_M, $t163)[1]) + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t165 = $l9 + 4; $t166 = $l3; if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$__astroPHP_M[$t165] = chr($t166 & 255); $__astroPHP_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroPHP_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroPHP_M[$t165 + 3] = chr(($t166 >> 24) & 255);
$t167 = $l9; $t168 = 0; if ($t167 < 0 || $t167 + 1 > $__astroPHP_N) __oob($t167);
$__astroPHP_M[$t167] = chr($t168 & 255);
$t169 = $l2 + 20; $t170 = ($l4 + 1) & 0xFFFFFFFF; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
$__astroPHP_M[$t169] = chr($t170 & 255); $__astroPHP_M[$t169 + 1] = chr(($t170 >> 8) & 255); $__astroPHP_M[$t169 + 2] = chr(($t170 >> 16) & 255); $__astroPHP_M[$t169 + 3] = chr(($t170 >> 24) & 255);
continue 3;
} while (false);
$t171 = C918::f918($l1);
$l3 = $t171;
$l4 = 0;
} while (false);
$l4 = $l4;
$l3 = $l3;
do {
$t172 = $l2 + 20; if ($t172 < 0 || $t172 + 4 > $__astroPHP_N) __oob($t172);
$t173 = $l2 + 24; if ($t173 < 0 || $t173 + 4 > $__astroPHP_N) __oob($t173);
$l9 = unpack('V', $__astroPHP_M, $t173)[1];
$t174 = ((unpack('V', $__astroPHP_M, $t172)[1]) !== $l9);
if ($t174) { break 1; }
$t175 = C153::f153(($l2 + 16) & 0xFFFFFFFF, $l9, 1);
$l9 = $t175 & 255;
$t176 = ($l9 !== 2);
if ($t176) { break 5; }
} while (false);
$t177 = $l2 + 16; if ($t177 < 0 || $t177 + 4 > $__astroPHP_N) __oob($t177);
$t178 = $l2 + 20; if ($t178 < 0 || $t178 + 4 > $__astroPHP_N) __oob($t178);
$l9 = unpack('V', $__astroPHP_M, $t178)[1];
$l5 = ((unpack('V', $__astroPHP_M, $t177)[1]) + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t179 = $l5 + 4; $t180 = $l3; if ($t179 < 0 || $t179 + 4 > $__astroPHP_N) __oob($t179);
$__astroPHP_M[$t179] = chr($t180 & 255); $__astroPHP_M[$t179 + 1] = chr(($t180 >> 8) & 255); $__astroPHP_M[$t179 + 2] = chr(($t180 >> 16) & 255); $__astroPHP_M[$t179 + 3] = chr(($t180 >> 24) & 255);
$t181 = $l5; $t182 = $l4; if ($t181 < 0 || $t181 + 1 > $__astroPHP_N) __oob($t181);
$__astroPHP_M[$t181] = chr($t182 & 255);
$t183 = $l2 + 20; $t184 = ($l9 + 1) & 0xFFFFFFFF; if ($t183 < 0 || $t183 + 4 > $__astroPHP_N) __oob($t183);
$__astroPHP_M[$t183] = chr($t184 & 255); $__astroPHP_M[$t183 + 1] = chr(($t184 >> 8) & 255); $__astroPHP_M[$t183 + 2] = chr(($t184 >> 16) & 255); $__astroPHP_M[$t183 + 3] = chr(($t184 >> 24) & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t185 = $l2 + 24; if ($t185 < 0 || $t185 + 8 > $__astroPHP_N) __oob($t185);
$t186 = $l0 + 8; $t187 = unpack('P', $__astroPHP_M, $t185)[1]; if ($t186 < 0 || $t186 + 8 > $__astroPHP_N) __oob($t186);
__st64($__astroPHP_M, $t186, $t187);
$t188 = $l2 + 16; if ($t188 < 0 || $t188 + 8 > $__astroPHP_N) __oob($t188);
$t189 = $l0; $t190 = unpack('P', $__astroPHP_M, $t188)[1]; if ($t189 < 0 || $t189 + 8 > $__astroPHP_N) __oob($t189);
__st64($__astroPHP_M, $t189, $t190);
$__astroPHP_G0 = ($l2 + 96) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l9 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
