<?php
namespace AstroPHP\Internal\Generated;
final class C252 {
public static function f252($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l11 = unpack('P', $__astroPHP_M, $t0)[1];
$l4 = ($l11 & 0xFFFFFFFF);
do {
$l5 = $l2 & 255;
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l6 = (((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF)) & 255;
$t2 = ($l5 !== $l6);
if ($t2) { break 1; }
do {
$t3 = (((($l2 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t3) { break 1; }
$t4 = $l1 + 298; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = (((ord($__astroPHP_M[$t4])) & 1) === 0);
if ($t5) { break 1; }
C150::f150($l1, $l4, ((__shru64($l11, 32)) & 0xFFFFFFFF));
} while (false);
$t6 = $l1 + 292; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l1 + 548; $t8 = unpack('V', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
C151::f151(($l3 + 32) & 0xFFFFFFFF, $l1);
$t9 = $l3 + 32; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l11 = unpack('P', $__astroPHP_M, $t9)[1];
$t10 = $l3 + 40; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$t11 = $l1 + 296; $t12 = unpack('P', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
$t13 = $l1 + 288; $t14 = $l11; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
} while (false);
C250::f250(($l3 + 8) & 0xFFFFFFFF, $l1, 92);
$t15 = $l3 + 12; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l7 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l3 + 8; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$l8 = ord($__astroPHP_M[$t16]);
do {
do {
$t17 = ($l5 === $l6);
if ($t17) { break 1; }
$t18 = $l1 + 296; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = (($l2 & 255) === ((ord($__astroPHP_M[$t18])) & 255));
if ($t19) { break 1; }
$l1 = $l8;
$l2 = $l7;
break 2;
} while (false);
do {
do {
$t20 = $l1 + 544; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l6 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l6 + 8; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l9 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l9 + 16; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l10 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = ($l10 >= 8);
if ($t23) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l5 = 0;
$l10 = (($l10 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t24 = $l9; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = ($l10 < (unpack('V', $__astroPHP_M, $t24)[1]));
if ($t25) { break 1; }
$t26 = $l9 + 16; $t27 = $l10; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$l5 = $l10;
} while (false);
$l9 = $l5;
$l5 = $l9;
do {
$t28 = $l9;
if ($t28) { break 1; }
$t29 = C1786::f1786($l6, 4, 8);
$l5 = $t29;
} while (false);
do {
do {
$l5 = $l5;
$t30 = ($l5 === 0);
if ($t30) { break 1; }
$t31 = $l5 + 4; $t32 = $l7; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l5; $t34 = $l8 & 255; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l3 + 28; $t36 = $l6; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l3 + 20; $t38 = 4294967297; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
__st64($__astroPHP_M, $t37, $t38);
$t39 = $l3 + 16; $t40 = $l5; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
do {
$l8 = $l2 & 255;
$t41 = $l1 + 296; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
$t42 = ($l8 !== ((((unpack('P', $__astroPHP_M, $t41)[1]) & 0xFFFFFFFF)) & 255));
if ($t42) { break 1; }
$l9 = (int)((((($l2 + 4294967291) & 0xFFFFFFFF) & 255) > 86));
$t43 = $l1 + 288; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
$l11 = unpack('P', $__astroPHP_M, $t43)[1];
$l2 = ($l11 & 0xFFFFFFFF);
$l5 = ((__shru64($l11, 32)) & 0xFFFFFFFF);
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
$l2 = $l2;
do {
$t44 = $l9;
if ($t44) { break 1; }
$t45 = $l1 + 298; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$t46 = (((ord($__astroPHP_M[$t45])) & 1) === 0);
if ($t46) { break 1; }
C150::f150($l1, $l2, $l5);
} while (false);
$t47 = $l1 + 292; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = $l1 + 548; $t49 = unpack('V', $__astroPHP_M, $t47)[1]; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
C151::f151(($l3 + 32) & 0xFFFFFFFF, $l1);
$t50 = $l3 + 32; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
$l11 = unpack('P', $__astroPHP_M, $t50)[1];
$t51 = $l3 + 40; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
$t52 = $l1 + 296; $t53 = unpack('P', $__astroPHP_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
$t54 = $l1 + 288; $t55 = $l11; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
__st64($__astroPHP_M, $t54, $t55);
C250::f250($l3, $l1, 92);
$t56 = $l3 + 4; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l2 = unpack('V', $__astroPHP_M, $t56)[1];
$t57 = $l3; if ($t57 < 0 || $t57 + 1 > $__astroPHP_N) __oob($t57);
$l5 = ord($__astroPHP_M[$t57]);
do {
$t58 = $l3 + 20; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$t59 = $l3 + 24; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l6 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = ((unpack('V', $__astroPHP_M, $t58)[1]) !== $l6);
if ($t60) { break 1; }
$t61 = C153::f153(($l3 + 16) & 0xFFFFFFFF, $l6, 1);
$l6 = $t61 & 255;
$t62 = ($l6 !== 2);
if ($t62) { break 5; }
} while (false);
$t63 = $l3 + 16; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$t64 = $l3 + 20; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l6 = unpack('V', $__astroPHP_M, $t64)[1];
$l7 = ((unpack('V', $__astroPHP_M, $t63)[1]) + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t65 = $l7 + 4; $t66 = $l2; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l7; $t68 = $l5; if ($t67 < 0 || $t67 + 1 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255);
$t69 = $l3 + 20; $t70 = ($l6 + 1) & 0xFFFFFFFF; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l1 + 288; if ($t71 < 0 || $t71 + 8 > $__astroPHP_N) __oob($t71);
$l11 = unpack('P', $__astroPHP_M, $t71)[1];
$l2 = ($l11 & 0xFFFFFFFF);
$l5 = ((__shru64($l11, 32)) & 0xFFFFFFFF);
$t72 = $l1 + 296; if ($t72 < 0 || $t72 + 1 > $__astroPHP_N) __oob($t72);
$t73 = ($l8 === (ord($__astroPHP_M[$t72])));
if ($t73) { continue 1; }
break;
}
} while (false);
$t74 = $l1 + 548; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l2 = unpack('V', $__astroPHP_M, $t74)[1];
do {
do {
do {
$t75 = ($l8 === 92);
if ($t75) { break 1; }
$t76 = ($l8 === 119);
if ($t76) { break 2; }
C1867::f1867(1078912, 40, 1078952);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t77 = $l1 + 544; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l5 = unpack('V', $__astroPHP_M, $t77)[1];
$t78 = $l3 + 24; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
$t79 = $l3 + 40; $t80 = unpack('P', $__astroPHP_M, $t78)[1]; if ($t79 < 0 || $t79 + 8 > $__astroPHP_N) __oob($t79);
__st64($__astroPHP_M, $t79, $t80);
$t81 = $l3 + 16; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
$t82 = $l3 + 32; $t83 = unpack('P', $__astroPHP_M, $t81)[1]; if ($t82 < 0 || $t82 + 8 > $__astroPHP_N) __oob($t82);
__st64($__astroPHP_M, $t82, $t83);
do {
do {
$t84 = $l5 + 8; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l6 = unpack('V', $__astroPHP_M, $t84)[1];
$t85 = $l6 + 16; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l7 = unpack('V', $__astroPHP_M, $t85)[1];
$t86 = ($l7 >= 28);
if ($t86) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l7 = (($l7 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t87 = $l6; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$t88 = ($l7 < (unpack('V', $__astroPHP_M, $t87)[1]));
if ($t88) { break 1; }
$t89 = $l6 + 16; $t90 = $l7; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$l1 = $l7;
} while (false);
$l6 = $l1;
$l1 = $l6;
do {
$t91 = $l6;
if ($t91) { break 1; }
$t92 = C1786::f1786($l5, 4, 28);
$l1 = $t92;
} while (false);
$l1 = $l1;
$t93 = ($l1 === 0);
if ($t93) { break 3; }
$t94 = $l1 + 4; $t95 = $l2; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l1; $t97 = $l4; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l1 + 24; $t99 = 4294967295; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255); $__astroPHP_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroPHP_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroPHP_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l3 + 32; if ($t100 < 0 || $t100 + 8 > $__astroPHP_N) __oob($t100);
$t101 = $l1 + 8; $t102 = unpack('P', $__astroPHP_M, $t100)[1]; if ($t101 < 0 || $t101 + 8 > $__astroPHP_N) __oob($t101);
__st64($__astroPHP_M, $t101, $t102);
$t103 = $l3 + 40; if ($t103 < 0 || $t103 + 8 > $__astroPHP_N) __oob($t103);
$t104 = $l1 + 16; $t105 = unpack('P', $__astroPHP_M, $t103)[1]; if ($t104 < 0 || $t104 + 8 > $__astroPHP_N) __oob($t104);
__st64($__astroPHP_M, $t104, $t105);
$l2 = $l1;
$l1 = 21;
break 2;
} while (false);
$t106 = $l1 + 544; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$l5 = unpack('V', $__astroPHP_M, $t106)[1];
$t107 = $l3 + 24; if ($t107 < 0 || $t107 + 8 > $__astroPHP_N) __oob($t107);
$t108 = $l3 + 40; $t109 = unpack('P', $__astroPHP_M, $t107)[1]; if ($t108 < 0 || $t108 + 8 > $__astroPHP_N) __oob($t108);
__st64($__astroPHP_M, $t108, $t109);
$t110 = $l3 + 16; if ($t110 < 0 || $t110 + 8 > $__astroPHP_N) __oob($t110);
$t111 = $l3 + 32; $t112 = unpack('P', $__astroPHP_M, $t110)[1]; if ($t111 < 0 || $t111 + 8 > $__astroPHP_N) __oob($t111);
__st64($__astroPHP_M, $t111, $t112);
do {
do {
$t113 = $l5 + 8; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$l6 = unpack('V', $__astroPHP_M, $t113)[1];
$t114 = $l6 + 16; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$l7 = unpack('V', $__astroPHP_M, $t114)[1];
$t115 = ($l7 >= 28);
if ($t115) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l7 = (($l7 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t116 = $l6; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$t117 = ($l7 < (unpack('V', $__astroPHP_M, $t116)[1]));
if ($t117) { break 1; }
$t118 = $l6 + 16; $t119 = $l7; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255); $__astroPHP_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroPHP_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroPHP_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$l1 = $l7;
} while (false);
$l6 = $l1;
$l1 = $l6;
do {
$t120 = $l6;
if ($t120) { break 1; }
$t121 = C1786::f1786($l5, 4, 28);
$l1 = $t121;
} while (false);
$l1 = $l1;
$t122 = ($l1 === 0);
if ($t122) { break 2; }
$t123 = $l1 + 4; $t124 = $l2; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$__astroPHP_M[$t123] = chr($t124 & 255); $__astroPHP_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroPHP_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroPHP_M[$t123 + 3] = chr(($t124 >> 24) & 255);
$t125 = $l1; $t126 = $l4; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$__astroPHP_M[$t125] = chr($t126 & 255); $__astroPHP_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroPHP_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroPHP_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = $l1 + 24; $t128 = 4294967295; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$__astroPHP_M[$t127] = chr($t128 & 255); $__astroPHP_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroPHP_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroPHP_M[$t127 + 3] = chr(($t128 >> 24) & 255);
$t129 = $l3 + 32; if ($t129 < 0 || $t129 + 8 > $__astroPHP_N) __oob($t129);
$t130 = $l1 + 8; $t131 = unpack('P', $__astroPHP_M, $t129)[1]; if ($t130 < 0 || $t130 + 8 > $__astroPHP_N) __oob($t130);
__st64($__astroPHP_M, $t130, $t131);
$t132 = $l3 + 40; if ($t132 < 0 || $t132 + 8 > $__astroPHP_N) __oob($t132);
$t133 = $l1 + 16; $t134 = unpack('P', $__astroPHP_M, $t132)[1]; if ($t133 < 0 || $t133 + 8 > $__astroPHP_N) __oob($t133);
__st64($__astroPHP_M, $t133, $t134);
$l2 = $l1;
$l1 = 33;
} while (false);
$l1 = $l1;
$l2 = $l2;
break 3;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l6 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t135 = $l0; $t136 = $l1; if ($t135 < 0 || $t135 + 1 > $__astroPHP_N) __oob($t135);
$__astroPHP_M[$t135] = chr($t136 & 255);
$t137 = $l0 + 4; $t138 = $l2; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$__astroPHP_M[$t137] = chr($t138 & 255); $__astroPHP_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroPHP_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroPHP_M[$t137 + 3] = chr(($t138 >> 24) & 255);
$__astroPHP_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
