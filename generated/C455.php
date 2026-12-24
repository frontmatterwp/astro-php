<?php
namespace AstroPHP\Internal\Generated;
final class C455 {
public static function f455($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 144) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 308; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 304; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = unpack('V', $__astroPHP_M, $t1)[1];
do {
do {
$t2 = $l1 + 548; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l6 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l6 === 0);
if ($t3) { break 1; }
do {
do {
$t4 = ($l4 > $l6);
if ($t4) { break 1; }
$l7 = (int)(($l4 === $l6));
break 2;
} while (false);
$t5 = (($l5 + $l6) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l7 = (int)((__s32((__s8_32(ord($__astroPHP_M[$t5])))) > __s32(4294967231)));
} while (false);
$t6 = $l7;
if ($t6) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l4 = ($l4 - $l6) & 0xFFFFFFFF;
$l5 = ($l5 + $l6) & 0xFFFFFFFF;
} while (false);
$l8 = $l4;
do {
do {
do {
do {
do {
$l9 = $l5;
$t7 = ($l9 === 0);
if ($t7) { break 1; }
C1626::f1626(($l3 + 56) & 0xFFFFFFFF, $l9, $l8, 1079680, 3);
do {
$t8 = $l3 + 56; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l4 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l4;
if ($t9) { break 1; }
$l4 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l10 = $l4;
$l7 = ($l9 + $l10) & 0xFFFFFFFF;
do {
do {
$l11 = ($l8 - $l10) & 0xFFFFFFFF;
$t10 = ($l11 > 7);
if ($t10) { break 1; }
$t11 = ($l8 === $l10);
if ($t11) { break 5; }
$l4 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l4 = $l4;
$t12 = (($l7 + $l4) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = ((ord($__astroPHP_M[$t12])) !== 62);
if ($t13) { break 1; }
$l4 = $l4;
break 4;
} while (false);
$l5 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = $l5;
$t14 = ($l11 !== $l5);
if ($t14) { continue 1; }
break 6;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1908::f1908(($l3 + 48) & 0xFFFFFFFF, 62, $l7, $l11);
$t15 = $l3 + 48; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = ((unpack('V', $__astroPHP_M, $t15)[1]) !== 1);
if ($t16) { break 4; }
$t17 = $l3 + 52; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l4 = unpack('V', $__astroPHP_M, $t17)[1];
} while (false);
do {
$l4 = ($l4 + $l10) & 0xFFFFFFFF;
$t18 = ($l4 >= $l8);
if ($t18) { break 1; }
$l5 = ($l9 + $l4) & 0xFFFFFFFF;
$t19 = $l5; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$t20 = ((ord($__astroPHP_M[$t19])) !== 62);
if ($t20) { break 1; }
do {
$t21 = ($l4 === 0);
if ($t21) { break 1; }
do {
$t22 = ($l8 === 1);
if ($t22) { break 1; }
$t23 = $l9 + 1; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$t24 = (__s32((__s8_32(ord($__astroPHP_M[$t23])))) < __s32(4294967232));
if ($t24) { break 2; }
$t25 = ($l4 === $l8);
if ($t25) { break 1; }
$t26 = $l5; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$t27 = (__s32((__s8_32(ord($__astroPHP_M[$t26])))) <= __s32(4294967231));
if ($t27) { break 2; }
} while (false);
$l5 = ($l9 + 1) & 0xFFFFFFFF;
$l7 = ($l4 + 4294967295) & 0xFFFFFFFF;
C1626::f1626(($l3 + 40) & 0xFFFFFFFF, $l5, $l7, 1079860, 7);
do {
do {
$t28 = $l3 + 40; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l11 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = ($l11 === 0);
if ($t29) { break 1; }
$l11 = $l11;
$t30 = $l3 + 44; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l8 = unpack('V', $__astroPHP_M, $t30)[1];
break 2;
} while (false);
C1626::f1626(($l3 + 32) & 0xFFFFFFFF, $l5, $l7, 1079524, 7);
$t31 = $l3 + 32; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l11 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = $l3 + 36; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l8 = unpack('V', $__astroPHP_M, $t32)[1];
} while (false);
$l9 = $l11;
$l11 = $l9;
$l8 = $l8;
do {
$t33 = $l9;
if ($t33) { break 1; }
C1626::f1626(($l3 + 24) & 0xFFFFFFFF, $l5, $l7, 1079531, 7);
$t34 = $l3 + 24; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l11 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l3 + 28; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l8 = unpack('V', $__astroPHP_M, $t35)[1];
} while (false);
$l8 = $l8;
C1767::f1767(($l3 + 16) & 0xFFFFFFFF, $l5, $l7);
do {
do {
$l5 = $l11;
$t36 = $l5;
if ($t36) { break 1; }
$t37 = $l3 + 16; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l5 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = $l3 + 20; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l7 = unpack('V', $__astroPHP_M, $t38)[1];
break 2;
} while (false);
C1767::f1767(($l3 + 8) & 0xFFFFFFFF, $l5, $l8);
$t39 = $l3 + 8; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l5 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = $l3 + 12; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l7 = unpack('V', $__astroPHP_M, $t40)[1];
} while (false);
$l11 = $l7;
$l9 = $l5;
do {
do {
$t41 = $l1 + 544; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l10 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = $l10 + 8; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l7 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = $l7 + 16; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l8 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = ($l8 >= 16);
if ($t44) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l5 = 0;
$l8 = (($l8 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t45 = $l7; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = ($l8 < (unpack('V', $__astroPHP_M, $t45)[1]));
if ($t46) { break 1; }
$t47 = $l7 + 16; $t48 = $l8; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$l5 = $l8;
} while (false);
$l7 = $l5;
$l5 = $l7;
do {
$t49 = $l7;
if ($t49) { break 1; }
$t50 = C1786::f1786($l10, 4, 16);
$l5 = $t50;
} while (false);
$l8 = $l5;
$t51 = ($l8 === 0);
if ($t51) { break 9; }
$t52 = $l8 + 12; $t53 = $l11; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l8 + 8; $t55 = $l9; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$l4 = ((($l6 + $l4) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$t56 = $l8 + 4; $t57 = $l4; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l8; $t59 = $l2; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l1 + 64; $t61 = $l4; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l1 + 48; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$t63 = $l1 + 56; $t64 = ((unpack('V', $__astroPHP_M, $t62)[1]) + $l4) & 0xFFFFFFFF; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = C461::f461($l1);
$l4 = $t65;
$t66 = $l1 + 208; $t67 = $l4; if ($t66 < 0 || $t66 + 1 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255);
$t68 = $l1 + 72; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
$l12 = ((unpack('P', $__astroPHP_M, $t68)[1]) & -256) | ($l4 & 255);
$t69 = $l1 + 72; $t70 = $l12; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
__st64($__astroPHP_M, $t69, $t70);
$t71 = $l1 + 56; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = $l1 + 48; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = $l1 + 64; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
$l13 = unpack('P', $__astroPHP_M, $t73)[1];
$l14 = (((((unpack('V', $__astroPHP_M, $t71)[1]) - (unpack('V', $__astroPHP_M, $t72)[1])) & 0xFFFFFFFF)) << (32 & 63)) | ($l13 & 4294967295);
$t74 = $l1 + 64; $t75 = $l14; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
__st64($__astroPHP_M, $t74, $t75);
do {
$t76 = $l1 + 200; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l4 = unpack('V', $__astroPHP_M, $t76)[1];
$t77 = $l1 + 184; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l6 = unpack('V', $__astroPHP_M, $t77)[1];
$t78 = ($l4 >= $l6);
if ($t78) { break 1; }
$l11 = ($l13 & 0xFFFFFFFF);
$l4 = ($l4 << (4 & 31)) & 0xFFFFFFFF;
$l5 = ((($l6 << (4 & 31)) & 0xFFFFFFFF) - $l4) & 0xFFFFFFFF;
$t79 = $l1 + 180; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l4 = ((($l4 + (unpack('V', $__astroPHP_M, $t79)[1])) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
$t80 = $l4; $t81 = $l11; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = (($l4 + 5) & 0xFFFFFFFF); $t83 = 0; if ($t82 < 0 || $t82 + 1 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255);
$l7 = ($l5 + 4294967280) & 0xFFFFFFFF;
$l5 = $l7;
$l4 = ($l4 + 16) & 0xFFFFFFFF;
$t84 = $l7;
if ($t84) { continue 1; }
break;
}
$t85 = $l1 + 200; $t86 = $l6; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255); $__astroPHP_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroPHP_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroPHP_M[$t85 + 3] = chr(($t86 >> 24) & 255);
} while (false);
$t87 = $l1 + 288; $t88 = $l14; if ($t87 < 0 || $t87 + 8 > $__astroPHP_N) __oob($t87);
__st64($__astroPHP_M, $t87, $t88);
$t89 = $l1 + 72; $t90 = 0; if ($t89 < 0 || $t89 + 8 > $__astroPHP_N) __oob($t89);
__st64($__astroPHP_M, $t89, $t90);
$t91 = $l1 + 64; $t92 = 0; if ($t91 < 0 || $t91 + 8 > $__astroPHP_N) __oob($t91);
__st64($__astroPHP_M, $t91, $t92);
$t93 = $l1 + 204; $t94 = 0; if ($t93 < 0 || $t93 + 2 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255);
$t95 = $l1 + 296; $t96 = $l12; if ($t95 < 0 || $t95 + 8 > $__astroPHP_N) __oob($t95);
__st64($__astroPHP_M, $t95, $t96);
$l1 = $l8;
$l4 = 6;
break 7;
} while (false);
C1898::f1898($l9, $l8, 1, $l4, 1079844);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = $l5;
$t97 = ($l8 >= $l5);
if ($t97) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t98 = $l3 + 60; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$l7 = unpack('V', $__astroPHP_M, $t98)[1];
C1896::f1896(($l3 + 80) & 0xFFFFFFFF, $l4, $l7, 1079700, 3);
C136::f136(($l3 + 68) & 0xFFFFFFFF, ($l3 + 80) & 0xFFFFFFFF);
$t99 = $l3 + 68; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$t100 = unpack('V', $__astroPHP_M, $t99)[1];
if ($t100) { break 2; }
} while (false);
do {
$t101 = $l1 + 296; if ($t101 < 0 || $t101 + 8 > $__astroPHP_N) __oob($t101);
$t102 = (((((((unpack('P', $__astroPHP_M, $t101)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t102) { break 1; }
$t103 = $l1 + 298; if ($t103 < 0 || $t103 + 1 > $__astroPHP_N) __oob($t103);
$t104 = (((ord($__astroPHP_M[$t103])) & 1) === 0);
if ($t104) { break 1; }
$t105 = $l1 + 288; if ($t105 < 0 || $t105 + 8 > $__astroPHP_N) __oob($t105);
$l12 = unpack('P', $__astroPHP_M, $t105)[1];
C150::f150($l1, ($l12 & 0xFFFFFFFF), ((__shru64($l12, 32)) & 0xFFFFFFFF));
} while (false);
$t106 = $l1 + 292; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$t107 = $l1 + 548; $t108 = unpack('V', $__astroPHP_M, $t106)[1]; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$__astroPHP_M[$t107] = chr($t108 & 255); $__astroPHP_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroPHP_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroPHP_M[$t107 + 3] = chr(($t108 >> 24) & 255);
C151::f151(($l3 + 80) & 0xFFFFFFFF, $l1);
$t109 = $l3 + 80; if ($t109 < 0 || $t109 + 8 > $__astroPHP_N) __oob($t109);
$l12 = unpack('P', $__astroPHP_M, $t109)[1];
$t110 = $l3 + 88; if ($t110 < 0 || $t110 + 8 > $__astroPHP_N) __oob($t110);
$l14 = unpack('P', $__astroPHP_M, $t110)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t111 = $l1 + 288; $t112 = $l12; if ($t111 < 0 || $t111 + 8 > $__astroPHP_N) __oob($t111);
__st64($__astroPHP_M, $t111, $t112);
$t113 = $l1 + 296; $t114 = $l14; if ($t113 < 0 || $t113 + 8 > $__astroPHP_N) __oob($t113);
__st64($__astroPHP_M, $t113, $t114);
while (true) {
\AstroPHP\Internal\Budget::tick();
$t115 = $l1 + 288; if ($t115 < 0 || $t115 + 8 > $__astroPHP_N) __oob($t115);
$l12 = unpack('P', $__astroPHP_M, $t115)[1];
do {
$t116 = $l1 + 296; if ($t116 < 0 || $t116 + 8 > $__astroPHP_N) __oob($t116);
$l4 = ((unpack('P', $__astroPHP_M, $t116)[1]) & 0xFFFFFFFF);
$l5 = $l4 & 255;
$t117 = ((($l5 + 4294967184) & 0xFFFFFFFF) < 2);
if ($t117) { break 1; }
$t118 = ($l5 === 0);
if ($t118) { break 4; }
do {
$t119 = ($l5 !== 130);
if ($t119) { break 1; }
do {
$t120 = (((($l4 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t120) { break 1; }
$t121 = $l1 + 298; if ($t121 < 0 || $t121 + 1 > $__astroPHP_N) __oob($t121);
$t122 = (((ord($__astroPHP_M[$t121])) & 1) === 0);
if ($t122) { break 1; }
C150::f150($l1, ($l12 & 0xFFFFFFFF), ((__shru64($l12, 32)) & 0xFFFFFFFF));
} while (false);
$t123 = $l1 + 292; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$t124 = $l1 + 548; $t125 = unpack('V', $__astroPHP_M, $t123)[1]; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$__astroPHP_M[$t124] = chr($t125 & 255); $__astroPHP_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroPHP_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroPHP_M[$t124 + 3] = chr(($t125 >> 24) & 255);
C151::f151(($l3 + 80) & 0xFFFFFFFF, $l1);
$t126 = $l3 + 80; if ($t126 < 0 || $t126 + 8 > $__astroPHP_N) __oob($t126);
$l12 = unpack('P', $__astroPHP_M, $t126)[1];
$t127 = $l3 + 88; if ($t127 < 0 || $t127 + 8 > $__astroPHP_N) __oob($t127);
$t128 = $l1 + 296; $t129 = unpack('P', $__astroPHP_M, $t127)[1]; if ($t128 < 0 || $t128 + 8 > $__astroPHP_N) __oob($t128);
__st64($__astroPHP_M, $t128, $t129);
$t130 = $l1 + 288; $t131 = $l12; if ($t130 < 0 || $t130 + 8 > $__astroPHP_N) __oob($t130);
__st64($__astroPHP_M, $t130, $t131);
$l1 = 0;
$l4 = 255;
break 7;
} while (false);
do {
$t132 = (((($l4 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t132) { break 1; }
$t133 = $l1 + 298; if ($t133 < 0 || $t133 + 1 > $__astroPHP_N) __oob($t133);
$t134 = (((ord($__astroPHP_M[$t133])) & 1) === 0);
if ($t134) { break 1; }
C150::f150($l1, ($l12 & 0xFFFFFFFF), ((__shru64($l12, 32)) & 0xFFFFFFFF));
} while (false);
$t135 = $l1 + 292; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$t136 = $l1 + 548; $t137 = unpack('V', $__astroPHP_M, $t135)[1]; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$__astroPHP_M[$t136] = chr($t137 & 255); $__astroPHP_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroPHP_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroPHP_M[$t136 + 3] = chr(($t137 >> 24) & 255);
C151::f151(($l3 + 80) & 0xFFFFFFFF, $l1);
$t138 = $l3 + 80; if ($t138 < 0 || $t138 + 8 > $__astroPHP_N) __oob($t138);
$l12 = unpack('P', $__astroPHP_M, $t138)[1];
$t139 = $l3 + 88; if ($t139 < 0 || $t139 + 8 > $__astroPHP_N) __oob($t139);
$l14 = unpack('P', $__astroPHP_M, $t139)[1];
continue 3;
} while (false);
do {
$t140 = (((($l4 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t140) { break 1; }
$t141 = $l1 + 298; if ($t141 < 0 || $t141 + 1 > $__astroPHP_N) __oob($t141);
$t142 = (((ord($__astroPHP_M[$t141])) & 1) === 0);
if ($t142) { break 1; }
C150::f150($l1, ($l12 & 0xFFFFFFFF), ((__shru64($l12, 32)) & 0xFFFFFFFF));
} while (false);
$t143 = $l1 + 292; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$t144 = $l1 + 548; $t145 = unpack('V', $__astroPHP_M, $t143)[1]; if ($t144 < 0 || $t144 + 4 > $__astroPHP_N) __oob($t144);
$__astroPHP_M[$t144] = chr($t145 & 255); $__astroPHP_M[$t144 + 1] = chr(($t145 >> 8) & 255); $__astroPHP_M[$t144 + 2] = chr(($t145 >> 16) & 255); $__astroPHP_M[$t144 + 3] = chr(($t145 >> 24) & 255);
C151::f151(($l3 + 80) & 0xFFFFFFFF, $l1);
$t146 = $l3 + 80; if ($t146 < 0 || $t146 + 8 > $__astroPHP_N) __oob($t146);
$l12 = unpack('P', $__astroPHP_M, $t146)[1];
$t147 = $l3 + 88; if ($t147 < 0 || $t147 + 8 > $__astroPHP_N) __oob($t147);
$l14 = unpack('P', $__astroPHP_M, $t147)[1];
$t148 = $l1 + 296; $t149 = $l14; if ($t148 < 0 || $t148 + 8 > $__astroPHP_N) __oob($t148);
__st64($__astroPHP_M, $t148, $t149);
$t150 = $l1 + 288; $t151 = $l12; if ($t150 < 0 || $t150 + 8 > $__astroPHP_N) __oob($t150);
__st64($__astroPHP_M, $t150, $t151);
do {
$t152 = (((($l14 & 0xFFFFFFFF)) & 255) !== 112);
if ($t152) { break 1; }
$t153 = $l1 + 292; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$t154 = $l1 + 548; $t155 = unpack('V', $__astroPHP_M, $t153)[1]; if ($t154 < 0 || $t154 + 4 > $__astroPHP_N) __oob($t154);
$__astroPHP_M[$t154] = chr($t155 & 255); $__astroPHP_M[$t154 + 1] = chr(($t155 >> 8) & 255); $__astroPHP_M[$t154 + 2] = chr(($t155 >> 16) & 255); $__astroPHP_M[$t154 + 3] = chr(($t155 >> 24) & 255);
C151::f151(($l3 + 80) & 0xFFFFFFFF, $l1);
$t156 = $l3 + 80; if ($t156 < 0 || $t156 + 8 > $__astroPHP_N) __oob($t156);
$l12 = unpack('P', $__astroPHP_M, $t156)[1];
$t157 = $l3 + 88; if ($t157 < 0 || $t157 + 8 > $__astroPHP_N) __oob($t157);
$t158 = $l1 + 296; $t159 = unpack('P', $__astroPHP_M, $t157)[1]; if ($t158 < 0 || $t158 + 8 > $__astroPHP_N) __oob($t158);
__st64($__astroPHP_M, $t158, $t159);
$t160 = $l1 + 288; $t161 = $l12; if ($t160 < 0 || $t160 + 8 > $__astroPHP_N) __oob($t160);
__st64($__astroPHP_M, $t160, $t161);
} while (false);
$t162 = $l1 + 296; if ($t162 < 0 || $t162 + 8 > $__astroPHP_N) __oob($t162);
$l4 = ((unpack('P', $__astroPHP_M, $t162)[1]) & 0xFFFFFFFF);
$t163 = (($l4 & 255) !== 130);
if ($t163) { continue 1; }
break;
}
break;
}
do {
$t164 = (((($l4 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t164) { break 1; }
$t165 = $l1 + 298; if ($t165 < 0 || $t165 + 1 > $__astroPHP_N) __oob($t165);
$t166 = (((ord($__astroPHP_M[$t165])) & 1) === 0);
if ($t166) { break 1; }
$t167 = $l1 + 288; if ($t167 < 0 || $t167 + 8 > $__astroPHP_N) __oob($t167);
$l12 = unpack('P', $__astroPHP_M, $t167)[1];
C150::f150($l1, ($l12 & 0xFFFFFFFF), ((__shru64($l12, 32)) & 0xFFFFFFFF));
} while (false);
$t168 = $l1 + 292; if ($t168 < 0 || $t168 + 4 > $__astroPHP_N) __oob($t168);
$t169 = $l1 + 548; $t170 = unpack('V', $__astroPHP_M, $t168)[1]; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
$__astroPHP_M[$t169] = chr($t170 & 255); $__astroPHP_M[$t169 + 1] = chr(($t170 >> 8) & 255); $__astroPHP_M[$t169 + 2] = chr(($t170 >> 16) & 255); $__astroPHP_M[$t169 + 3] = chr(($t170 >> 24) & 255);
C151::f151(($l3 + 80) & 0xFFFFFFFF, $l1);
$t171 = $l3 + 80; if ($t171 < 0 || $t171 + 8 > $__astroPHP_N) __oob($t171);
$l12 = unpack('P', $__astroPHP_M, $t171)[1];
$t172 = $l3 + 88; if ($t172 < 0 || $t172 + 8 > $__astroPHP_N) __oob($t172);
$t173 = $l1 + 296; $t174 = unpack('P', $__astroPHP_M, $t172)[1]; if ($t173 < 0 || $t173 + 8 > $__astroPHP_N) __oob($t173);
__st64($__astroPHP_M, $t173, $t174);
$t175 = $l1 + 288; $t176 = $l12; if ($t175 < 0 || $t175 + 8 > $__astroPHP_N) __oob($t175);
__st64($__astroPHP_M, $t175, $t176);
$l1 = 0;
$l4 = 255;
break 3;
} while (false);
$l1 = 0;
$l4 = 255;
break 2;
} while (false);
do {
do {
$t177 = $l3 + 72; if ($t177 < 0 || $t177 + 4 > $__astroPHP_N) __oob($t177);
$l5 = unpack('V', $__astroPHP_M, $t177)[1];
$l9 = $l5;
$t178 = ($l9 === 0);
if ($t178) { break 1; }
do {
do {
$t179 = ($l5 < $l7);
if ($t179) { break 1; }
$l8 = (int)(($l5 === $l7));
break 2;
} while (false);
$t180 = (($l4 + $l5) & 0xFFFFFFFF); if ($t180 < 0 || $t180 + 1 > $__astroPHP_N) __oob($t180);
$l8 = (int)((__s32((__s8_32(ord($__astroPHP_M[$t180])))) > __s32(4294967231)));
} while (false);
$l11 = 0;
$t181 = ($l8 === 0);
if ($t181) { break 2; }
} while (false);
$l11 = $l4;
} while (false);
$l11 = $l11;
$t182 = ($l11 === 0);
if ($t182) { break 2; }
do {
do {
$t183 = $l1 + 544; if ($t183 < 0 || $t183 + 4 > $__astroPHP_N) __oob($t183);
$l10 = unpack('V', $__astroPHP_M, $t183)[1];
$t184 = $l10 + 8; if ($t184 < 0 || $t184 + 4 > $__astroPHP_N) __oob($t184);
$l7 = unpack('V', $__astroPHP_M, $t184)[1];
$t185 = $l7 + 16; if ($t185 < 0 || $t185 + 4 > $__astroPHP_N) __oob($t185);
$l8 = unpack('V', $__astroPHP_M, $t185)[1];
$t186 = ($l8 >= 16);
if ($t186) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$l8 = (($l8 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t187 = $l7; if ($t187 < 0 || $t187 + 4 > $__astroPHP_N) __oob($t187);
$t188 = ($l8 < (unpack('V', $__astroPHP_M, $t187)[1]));
if ($t188) { break 1; }
$t189 = $l7 + 16; $t190 = $l8; if ($t189 < 0 || $t189 + 4 > $__astroPHP_N) __oob($t189);
$__astroPHP_M[$t189] = chr($t190 & 255); $__astroPHP_M[$t189 + 1] = chr(($t190 >> 8) & 255); $__astroPHP_M[$t189 + 2] = chr(($t190 >> 16) & 255); $__astroPHP_M[$t189 + 3] = chr(($t190 >> 24) & 255);
$l4 = $l8;
} while (false);
$l7 = $l4;
$l4 = $l7;
do {
$t191 = $l7;
if ($t191) { break 1; }
$t192 = C1786::f1786($l10, 4, 16);
$l4 = $t192;
} while (false);
$l8 = $l4;
$t193 = ($l8 === 0);
if ($t193) { break 3; }
$t194 = $l8 + 12; $t195 = $l9; if ($t194 < 0 || $t194 + 4 > $__astroPHP_N) __oob($t194);
$__astroPHP_M[$t194] = chr($t195 & 255); $__astroPHP_M[$t194 + 1] = chr(($t195 >> 8) & 255); $__astroPHP_M[$t194 + 2] = chr(($t195 >> 16) & 255); $__astroPHP_M[$t194 + 3] = chr(($t195 >> 24) & 255);
$t196 = $l8 + 8; $t197 = $l11; if ($t196 < 0 || $t196 + 4 > $__astroPHP_N) __oob($t196);
$__astroPHP_M[$t196] = chr($t197 & 255); $__astroPHP_M[$t196 + 1] = chr(($t197 >> 8) & 255); $__astroPHP_M[$t196 + 2] = chr(($t197 >> 16) & 255); $__astroPHP_M[$t196 + 3] = chr(($t197 >> 24) & 255);
$l4 = ((($l6 + $l5) & 0xFFFFFFFF) + 6) & 0xFFFFFFFF;
$t198 = $l8 + 4; $t199 = $l4; if ($t198 < 0 || $t198 + 4 > $__astroPHP_N) __oob($t198);
$__astroPHP_M[$t198] = chr($t199 & 255); $__astroPHP_M[$t198 + 1] = chr(($t199 >> 8) & 255); $__astroPHP_M[$t198 + 2] = chr(($t199 >> 16) & 255); $__astroPHP_M[$t198 + 3] = chr(($t199 >> 24) & 255);
$t200 = $l8; $t201 = $l2; if ($t200 < 0 || $t200 + 4 > $__astroPHP_N) __oob($t200);
$__astroPHP_M[$t200] = chr($t201 & 255); $__astroPHP_M[$t200 + 1] = chr(($t201 >> 8) & 255); $__astroPHP_M[$t200 + 2] = chr(($t201 >> 16) & 255); $__astroPHP_M[$t200 + 3] = chr(($t201 >> 24) & 255);
$t202 = $l1 + 64; $t203 = $l4; if ($t202 < 0 || $t202 + 4 > $__astroPHP_N) __oob($t202);
$__astroPHP_M[$t202] = chr($t203 & 255); $__astroPHP_M[$t202 + 1] = chr(($t203 >> 8) & 255); $__astroPHP_M[$t202 + 2] = chr(($t203 >> 16) & 255); $__astroPHP_M[$t202 + 3] = chr(($t203 >> 24) & 255);
$t204 = $l1 + 48; if ($t204 < 0 || $t204 + 4 > $__astroPHP_N) __oob($t204);
$t205 = $l1 + 56; $t206 = ((unpack('V', $__astroPHP_M, $t204)[1]) + $l4) & 0xFFFFFFFF; if ($t205 < 0 || $t205 + 4 > $__astroPHP_N) __oob($t205);
$__astroPHP_M[$t205] = chr($t206 & 255); $__astroPHP_M[$t205 + 1] = chr(($t206 >> 8) & 255); $__astroPHP_M[$t205 + 2] = chr(($t206 >> 16) & 255); $__astroPHP_M[$t205 + 3] = chr(($t206 >> 24) & 255);
$t207 = C461::f461($l1);
$l4 = $t207;
$t208 = $l1 + 208; $t209 = $l4; if ($t208 < 0 || $t208 + 1 > $__astroPHP_N) __oob($t208);
$__astroPHP_M[$t208] = chr($t209 & 255);
$t210 = $l1 + 72; if ($t210 < 0 || $t210 + 8 > $__astroPHP_N) __oob($t210);
$l12 = ((unpack('P', $__astroPHP_M, $t210)[1]) & -256) | ($l4 & 255);
$t211 = $l1 + 72; $t212 = $l12; if ($t211 < 0 || $t211 + 8 > $__astroPHP_N) __oob($t211);
__st64($__astroPHP_M, $t211, $t212);
$t213 = $l1 + 56; if ($t213 < 0 || $t213 + 4 > $__astroPHP_N) __oob($t213);
$t214 = $l1 + 48; if ($t214 < 0 || $t214 + 4 > $__astroPHP_N) __oob($t214);
$t215 = $l1 + 64; if ($t215 < 0 || $t215 + 8 > $__astroPHP_N) __oob($t215);
$l13 = unpack('P', $__astroPHP_M, $t215)[1];
$l14 = (((((unpack('V', $__astroPHP_M, $t213)[1]) - (unpack('V', $__astroPHP_M, $t214)[1])) & 0xFFFFFFFF)) << (32 & 63)) | ($l13 & 4294967295);
$t216 = $l1 + 64; $t217 = $l14; if ($t216 < 0 || $t216 + 8 > $__astroPHP_N) __oob($t216);
__st64($__astroPHP_M, $t216, $t217);
do {
$t218 = $l1 + 200; if ($t218 < 0 || $t218 + 4 > $__astroPHP_N) __oob($t218);
$l4 = unpack('V', $__astroPHP_M, $t218)[1];
$t219 = $l1 + 184; if ($t219 < 0 || $t219 + 4 > $__astroPHP_N) __oob($t219);
$l6 = unpack('V', $__astroPHP_M, $t219)[1];
$t220 = ($l4 >= $l6);
if ($t220) { break 1; }
$l11 = ($l13 & 0xFFFFFFFF);
$l4 = ($l4 << (4 & 31)) & 0xFFFFFFFF;
$l5 = ((($l6 << (4 & 31)) & 0xFFFFFFFF) - $l4) & 0xFFFFFFFF;
$t221 = $l1 + 180; if ($t221 < 0 || $t221 + 4 > $__astroPHP_N) __oob($t221);
$l4 = ((($l4 + (unpack('V', $__astroPHP_M, $t221)[1])) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
$t222 = $l4; $t223 = $l11; if ($t222 < 0 || $t222 + 4 > $__astroPHP_N) __oob($t222);
$__astroPHP_M[$t222] = chr($t223 & 255); $__astroPHP_M[$t222 + 1] = chr(($t223 >> 8) & 255); $__astroPHP_M[$t222 + 2] = chr(($t223 >> 16) & 255); $__astroPHP_M[$t222 + 3] = chr(($t223 >> 24) & 255);
$t224 = (($l4 + 5) & 0xFFFFFFFF); $t225 = 0; if ($t224 < 0 || $t224 + 1 > $__astroPHP_N) __oob($t224);
$__astroPHP_M[$t224] = chr($t225 & 255);
$l7 = ($l5 + 4294967280) & 0xFFFFFFFF;
$l5 = $l7;
$l4 = ($l4 + 16) & 0xFFFFFFFF;
$t226 = $l7;
if ($t226) { continue 1; }
break;
}
$t227 = $l1 + 200; $t228 = $l6; if ($t227 < 0 || $t227 + 4 > $__astroPHP_N) __oob($t227);
$__astroPHP_M[$t227] = chr($t228 & 255); $__astroPHP_M[$t227 + 1] = chr(($t228 >> 8) & 255); $__astroPHP_M[$t227 + 2] = chr(($t228 >> 16) & 255); $__astroPHP_M[$t227 + 3] = chr(($t228 >> 24) & 255);
} while (false);
$t229 = $l1 + 288; $t230 = $l14; if ($t229 < 0 || $t229 + 8 > $__astroPHP_N) __oob($t229);
__st64($__astroPHP_M, $t229, $t230);
$t231 = $l1 + 72; $t232 = 0; if ($t231 < 0 || $t231 + 8 > $__astroPHP_N) __oob($t231);
__st64($__astroPHP_M, $t231, $t232);
$t233 = $l1 + 64; $t234 = 0; if ($t233 < 0 || $t233 + 8 > $__astroPHP_N) __oob($t233);
__st64($__astroPHP_M, $t233, $t234);
$t235 = $l1 + 204; $t236 = 0; if ($t235 < 0 || $t235 + 2 > $__astroPHP_N) __oob($t235);
$__astroPHP_M[$t235] = chr($t236 & 255); $__astroPHP_M[$t235 + 1] = chr(($t236 >> 8) & 255);
$t237 = $l1 + 296; $t238 = $l12; if ($t237 < 0 || $t237 + 8 > $__astroPHP_N) __oob($t237);
__st64($__astroPHP_M, $t237, $t238);
$l1 = $l8;
$l4 = 7;
} while (false);
$t239 = $l0 + 4; $t240 = $l1; if ($t239 < 0 || $t239 + 4 > $__astroPHP_N) __oob($t239);
$__astroPHP_M[$t239] = chr($t240 & 255); $__astroPHP_M[$t239 + 1] = chr(($t240 >> 8) & 255); $__astroPHP_M[$t239 + 2] = chr(($t240 >> 16) & 255); $__astroPHP_M[$t239 + 3] = chr(($t240 >> 24) & 255);
$t241 = $l0; $t242 = $l4; if ($t241 < 0 || $t241 + 1 > $__astroPHP_N) __oob($t241);
$__astroPHP_M[$t241] = chr($t242 & 255);
$__astroPHP_G0 = ($l3 + 144) & 0xFFFFFFFF;
return;
} while (false);
C1898::f1898($l4, $l7, 0, $l9, 1079828);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
