<?php
namespace AstroPHP\Internal\Generated;
final class C875 {
public static function f875($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l3 + 24; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 16; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l3 + 28; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
do {
$t7 = $l1 + 312; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = unpack('V', $__astroPHP_M, $t7)[1];
if ($t8) { break 1; }
while (true) {
\AstroPHP\Internal\Budget::tick();
$t9 = $l1 + 288; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l12 = unpack('P', $__astroPHP_M, $t9)[1];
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
$t10 = $l1 + 296; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$l4 = ((unpack('P', $__astroPHP_M, $t10)[1]) & 0xFFFFFFFF);
$l5 = $l4 & 255;
$t11 = ($l5 + 4294967189) & 0xFFFFFFFF;
if ($t11 === 0) { break 3; } elseif ($t11 === 1) { break 2; } elseif ($t11 === 2) { break 4; } else { break 1; }
} while (false);
$t12 = ($l5 === 167);
if ($t12) { break 4; }
} while (false);
$t13 = $l3 + 24; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l0 + 8; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l3 + 16; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l0; $t18 = unpack('P', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
C142::f142(($l0 + 16) & 0xFFFFFFFF, $l1);
break 14;
} while (false);
$l5 = ($l12 & 0xFFFFFFFF);
do {
$t19 = (((($l4 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t19) { break 1; }
$t20 = $l1 + 298; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$t21 = (((ord($__astroPHP_M[$t20])) & 1) === 0);
if ($t21) { break 1; }
C150::f150($l1, $l5, ((__shru64($l12, 32)) & 0xFFFFFFFF));
} while (false);
$t22 = $l1 + 292; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = $l1 + 548; $t24 = unpack('V', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
C151::f151(($l3 + 32) & 0xFFFFFFFF, $l1);
$t25 = $l3 + 32; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$l12 = unpack('P', $__astroPHP_M, $t25)[1];
$t26 = $l3 + 40; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$l13 = unpack('P', $__astroPHP_M, $t26)[1];
$t27 = $l1 + 296; $t28 = $l13; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
__st64($__astroPHP_M, $t27, $t28);
$t29 = $l1 + 288; $t30 = $l12; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
__st64($__astroPHP_M, $t29, $t30);
$l4 = ($l13 & 0xFFFFFFFF);
$t31 = (($l4 & 255) === 130);
if ($t31) { break 3; }
$t32 = (((($l4 + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t32) { break 4; }
$t33 = (($l4 & 255) === 141);
if ($t33) { break 8; }
$t34 = $l3 + 24; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$t35 = $l0 + 8; $t36 = unpack('P', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
$t37 = $l3 + 16; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$t38 = $l0; $t39 = unpack('P', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
C142::f142(($l0 + 16) & 0xFFFFFFFF, $l1);
break 13;
} while (false);
$l6 = ($l12 & 0xFFFFFFFF);
do {
$t40 = (((($l4 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t40) { break 1; }
$t41 = $l1 + 298; if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$t42 = (((ord($__astroPHP_M[$t41])) & 1) === 0);
if ($t42) { break 1; }
C150::f150($l1, $l6, ((__shru64($l12, 32)) & 0xFFFFFFFF));
} while (false);
$t43 = $l1 + 292; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = $l1 + 548; $t45 = unpack('V', $__astroPHP_M, $t43)[1]; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
C151::f151(($l3 + 32) & 0xFFFFFFFF, $l1);
$t46 = $l3 + 32; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
$l12 = unpack('P', $__astroPHP_M, $t46)[1];
$t47 = $l3 + 40; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$l13 = unpack('P', $__astroPHP_M, $t47)[1];
$t48 = $l1 + 296; $t49 = $l13; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
__st64($__astroPHP_M, $t48, $t49);
$t50 = $l1 + 288; $t51 = $l12; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
__st64($__astroPHP_M, $t50, $t51);
$t52 = (((($l13 & 0xFFFFFFFF)) & 255) !== 102);
if ($t52) { break 4; }
$t53 = $l1 + 548; $t54 = __shru64($l12, 32); if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
C151::f151(($l3 + 32) & 0xFFFFFFFF, $l1);
$t55 = $l3 + 32; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
$l12 = unpack('P', $__astroPHP_M, $t55)[1];
$t56 = $l3 + 40; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
$t57 = $l1 + 296; $t58 = unpack('P', $__astroPHP_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
__st64($__astroPHP_M, $t57, $t58);
$t59 = $l1 + 288; $t60 = $l12; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
__st64($__astroPHP_M, $t59, $t60);
C451::f451(($l3 + 8) & 0xFFFFFFFF, $l1);
$t61 = $l3 + 12; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l7 = unpack('V', $__astroPHP_M, $t61)[1];
$t62 = $l3 + 8; if ($t62 < 0 || $t62 + 1 > $__astroPHP_N) __oob($t62);
$l8 = ord($__astroPHP_M[$t62]);
C452::f452($l1, 132);
$t63 = $l1 + 548; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l9 = unpack('V', $__astroPHP_M, $t63)[1];
$t64 = $l1 + 544; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l10 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = $l10 + 8; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l5 = unpack('V', $__astroPHP_M, $t65)[1];
$t66 = $l5 + 16; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l11 = unpack('V', $__astroPHP_M, $t66)[1];
$t67 = ($l11 >= 20);
if ($t67) { break 5; }
$l4 = 0;
break 6;
} while (false);
$t68 = C453::f453($l1);
$l5 = $t68;
do {
$t69 = $l3 + 20; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$t70 = $l3 + 24; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l6 = unpack('V', $__astroPHP_M, $t70)[1];
$t71 = ((unpack('V', $__astroPHP_M, $t69)[1]) === $l6);
if ($t71) { break 1; }
$l4 = 0;
$l5 = $l5;
break 9;
} while (false);
$l4 = 0;
$l5 = $l5;
$t72 = C153::f153(($l3 + 16) & 0xFFFFFFFF, $l6, 1);
$l6 = $t72 & 255;
$t73 = ($l6 === 2);
if ($t73) { break 8; }
C1790::f1790($l6 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t74 = C878::f878($l1, $l5, 1);
$l5 = $t74;
do {
$t75 = $l3 + 20; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$t76 = $l3 + 24; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l6 = unpack('V', $__astroPHP_M, $t76)[1];
$t77 = ((unpack('V', $__astroPHP_M, $t75)[1]) === $l6);
if ($t77) { break 1; }
$l4 = 2;
$l5 = $l5;
break 8;
} while (false);
$l4 = 2;
$l5 = $l5;
$t78 = C153::f153(($l3 + 16) & 0xFFFFFFFF, $l6, 1);
$l6 = $t78 & 255;
$t79 = ($l6 === 2);
if ($t79) { break 7; }
C1790::f1790($l6 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t80 = C873::f873($l1, $l5, 1);
$l5 = $t80;
do {
$t81 = $l3 + 20; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$t82 = $l3 + 24; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l6 = unpack('V', $__astroPHP_M, $t82)[1];
$t83 = ((unpack('V', $__astroPHP_M, $t81)[1]) === $l6);
if ($t83) { break 1; }
$l4 = 1;
$l5 = $l5;
break 7;
} while (false);
$l4 = 1;
$l5 = $l5;
$t84 = C153::f153(($l3 + 16) & 0xFFFFFFFF, $l6, 1);
$l6 = $t84 & 255;
$t85 = ($l6 === 2);
if ($t85) { break 6; }
C1790::f1790($l6 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t86 = C890::f890($l1, $l6, 1);
$l5 = $t86;
do {
$t87 = $l3 + 20; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$t88 = $l3 + 24; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$l6 = unpack('V', $__astroPHP_M, $t88)[1];
$t89 = ((unpack('V', $__astroPHP_M, $t87)[1]) === $l6);
if ($t89) { break 1; }
$l4 = 3;
$l5 = $l5;
break 6;
} while (false);
$l4 = 3;
$l5 = $l5;
$t90 = C153::f153(($l3 + 16) & 0xFFFFFFFF, $l6, 1);
$l6 = $t90 & 255;
$t91 = ($l6 === 2);
if ($t91) { break 5; }
C1790::f1790($l6 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 0;
$l11 = (($l11 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t92 = $l5; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$t93 = ($l11 < (unpack('V', $__astroPHP_M, $t92)[1]));
if ($t93) { break 1; }
$t94 = $l5 + 16; $t95 = $l11; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$l4 = $l11;
} while (false);
$l5 = $l4;
$l4 = $l5;
do {
$t96 = $l5;
if ($t96) { break 1; }
$t97 = C1786::f1786($l10, 4, 20);
$l4 = $t97;
} while (false);
$l5 = $l4;
$t98 = ($l5 === 0);
if ($t98) { break 2; }
$t99 = $l5 + 8; $t100 = $l8; if ($t99 < 0 || $t99 + 1 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255);
$t101 = $l5 + 4; $t102 = $l9; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255); $__astroPHP_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroPHP_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroPHP_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l5; $t104 = $l6; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$__astroPHP_M[$t103] = chr($t104 & 255); $__astroPHP_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroPHP_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroPHP_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = $l5 + 16; $t106 = 4294967295; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$__astroPHP_M[$t105] = chr($t106 & 255); $__astroPHP_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroPHP_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroPHP_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$t107 = $l5 + 12; $t108 = $l7; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$__astroPHP_M[$t107] = chr($t108 & 255); $__astroPHP_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroPHP_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroPHP_M[$t107 + 3] = chr(($t108 >> 24) & 255);
do {
$t109 = $l3 + 20; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$t110 = $l3 + 24; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$l6 = unpack('V', $__astroPHP_M, $t110)[1];
$t111 = ((unpack('V', $__astroPHP_M, $t109)[1]) === $l6);
if ($t111) { break 1; }
$l4 = 4;
$l5 = $l5;
break 4;
} while (false);
$l4 = 4;
$l5 = $l5;
$t112 = C153::f153(($l3 + 16) & 0xFFFFFFFF, $l6, 1);
$l6 = $t112 & 255;
$t113 = ($l6 === 2);
if ($t113) { break 3; }
C1790::f1790($l6 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t114 = $l1 + 292; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$t115 = $l1 + 548; $t116 = unpack('V', $__astroPHP_M, $t114)[1]; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$__astroPHP_M[$t115] = chr($t116 & 255); $__astroPHP_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroPHP_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroPHP_M[$t115 + 3] = chr(($t116 >> 24) & 255);
C151::f151(($l3 + 32) & 0xFFFFFFFF, $l1);
$t117 = $l3 + 32; if ($t117 < 0 || $t117 + 8 > $__astroPHP_N) __oob($t117);
$l12 = unpack('P', $__astroPHP_M, $t117)[1];
$t118 = $l3 + 40; if ($t118 < 0 || $t118 + 8 > $__astroPHP_N) __oob($t118);
$t119 = $l1 + 296; $t120 = unpack('P', $__astroPHP_M, $t118)[1]; if ($t119 < 0 || $t119 + 8 > $__astroPHP_N) __oob($t119);
__st64($__astroPHP_M, $t119, $t120);
$t121 = $l1 + 288; $t122 = $l12; if ($t121 < 0 || $t121 + 8 > $__astroPHP_N) __oob($t121);
__st64($__astroPHP_M, $t121, $t122);
C889::f889(($l0 + 16) & 0xFFFFFFFF, $l1, $l5, $l2);
$t123 = $l3 + 24; if ($t123 < 0 || $t123 + 8 > $__astroPHP_N) __oob($t123);
$t124 = $l0 + 8; $t125 = unpack('P', $__astroPHP_M, $t123)[1]; if ($t124 < 0 || $t124 + 8 > $__astroPHP_N) __oob($t124);
__st64($__astroPHP_M, $t124, $t125);
$t126 = $l3 + 16; if ($t126 < 0 || $t126 + 8 > $__astroPHP_N) __oob($t126);
$t127 = $l0; $t128 = unpack('P', $__astroPHP_M, $t126)[1]; if ($t127 < 0 || $t127 + 8 > $__astroPHP_N) __oob($t127);
__st64($__astroPHP_M, $t127, $t128);
break 5;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t129 = $l3 + 16; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$t130 = $l3 + 20; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$l6 = unpack('V', $__astroPHP_M, $t130)[1];
$l7 = ((unpack('V', $__astroPHP_M, $t129)[1]) + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t131 = $l7 + 4; $t132 = $l5; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$__astroPHP_M[$t131] = chr($t132 & 255); $__astroPHP_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroPHP_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroPHP_M[$t131 + 3] = chr(($t132 >> 24) & 255);
$t133 = $l7; $t134 = $l4; if ($t133 < 0 || $t133 + 1 > $__astroPHP_N) __oob($t133);
$__astroPHP_M[$t133] = chr($t134 & 255);
$t135 = $l3 + 20; $t136 = ($l6 + 1) & 0xFFFFFFFF; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$__astroPHP_M[$t135] = chr($t136 & 255); $__astroPHP_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroPHP_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroPHP_M[$t135 + 3] = chr(($t136 >> 24) & 255);
$t137 = $l1 + 312; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$t138 = ((unpack('V', $__astroPHP_M, $t137)[1]) === 0);
if ($t138) { continue 1; }
break;
}
} while (false);
$t139 = $l3 + 16; if ($t139 < 0 || $t139 + 8 > $__astroPHP_N) __oob($t139);
$t140 = $l0; $t141 = unpack('P', $__astroPHP_M, $t139)[1]; if ($t140 < 0 || $t140 + 8 > $__astroPHP_N) __oob($t140);
__st64($__astroPHP_M, $t140, $t141);
$t142 = $l3 + 24; if ($t142 < 0 || $t142 + 8 > $__astroPHP_N) __oob($t142);
$t143 = $l0 + 8; $t144 = unpack('P', $__astroPHP_M, $t142)[1]; if ($t143 < 0 || $t143 + 8 > $__astroPHP_N) __oob($t143);
__st64($__astroPHP_M, $t143, $t144);
$t145 = $l0 + 28; $t146 = 4294967295; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$__astroPHP_M[$t145] = chr($t146 & 255); $__astroPHP_M[$t145 + 1] = chr(($t146 >> 8) & 255); $__astroPHP_M[$t145 + 2] = chr(($t146 >> 16) & 255); $__astroPHP_M[$t145 + 3] = chr(($t146 >> 24) & 255);
$t147 = $l0 + 16; $t148 = 1; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$__astroPHP_M[$t147] = chr($t148 & 255); $__astroPHP_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroPHP_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroPHP_M[$t147 + 3] = chr(($t148 >> 24) & 255);
$t149 = $l1 + 288; if ($t149 < 0 || $t149 + 8 > $__astroPHP_N) __oob($t149);
$l12 = unpack('P', $__astroPHP_M, $t149)[1];
$t150 = $l0 + 20; $t151 = $l12; if ($t150 < 0 || $t150 + 4 > $__astroPHP_N) __oob($t150);
$__astroPHP_M[$t150] = chr($t151 & 255); $__astroPHP_M[$t150 + 1] = chr(($t151 >> 8) & 255); $__astroPHP_M[$t150 + 2] = chr(($t151 >> 16) & 255); $__astroPHP_M[$t150 + 3] = chr(($t151 >> 24) & 255);
$t152 = $l0 + 24; $t153 = __shru64($l12, 32); if ($t152 < 0 || $t152 + 4 > $__astroPHP_N) __oob($t152);
$__astroPHP_M[$t152] = chr($t153 & 255); $__astroPHP_M[$t152 + 1] = chr(($t153 >> 8) & 255); $__astroPHP_M[$t152 + 2] = chr(($t153 >> 16) & 255); $__astroPHP_M[$t152 + 3] = chr(($t153 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
