<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9245 {
public static function f9245($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l6 = ($__astroCompiler_G0 - 128) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
$t0 = $l6 + 28; $t1 = $l4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 24; $t3 = $l3; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$l7 = $l3;
$l8 = $l4;
do {
$t4 = ($l4 !== 4294967295);
if ($t4) { break 1; }
$t5 = $l3 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l8 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l3 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l7 = unpack('V', $__astroCompiler_M, $t6)[1];
} while (false);
C7513::f7513(($l6 + 16) & 0xFFFFFFFF, ($l6 + 105) & 0xFFFFFFFF, 16, $l7, $l8);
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
$t7 = $l6 + 16; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l7 = unpack('V', $__astroCompiler_M, $t7)[1];
$l8 = ($l7) ? $l7 : 1198568;
$t8 = $l6 + 20; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l7 = ($l7) ? (unpack('V', $__astroCompiler_M, $t8)[1]) : 1;
$t9 = C716::f716($l8, $l7, 1204837, 9);
$t10 = $t9;
if ($t10) { break 1; }
$t11 = C716::f716($l8, $l7, 1204846, 11);
$t12 = $t11;
if ($t12) { break 3; }
$t13 = C716::f716($l8, $l7, 1204857, 14);
$t14 = $t13;
if ($t14) { break 4; }
$t15 = C716::f716($l8, $l7, 1204871, 16);
$t16 = $t15;
if ($t16) { break 5; }
$t17 = C716::f716($l8, $l7, 1204887, 7);
$t18 = $t17;
if ($t18) { break 6; }
$t19 = C716::f716($l8, $l7, 1204894, 12);
$t20 = $t19;
if ($t20) { break 7; }
$t21 = C716::f716($l8, $l7, 1204906, 2);
$t22 = $t21;
if ($t22) { break 8; }
$t23 = C716::f716($l8, $l7, 1204908, 5);
$t24 = $t23;
if ($t24) { break 9; }
$t25 = C716::f716($l8, $l7, 1204913, 3);
$t26 = $t25;
if ($t26) { break 10; }
do {
$t27 = C716::f716($l8, $l7, 1204796, 4);
$t28 = $t27;
if ($t28) { break 1; }
do {
$t29 = C716::f716($l8, $l7, 1204648, 3);
$t30 = $t29;
if ($t30) { break 1; }
$l7 = $l3;
$l8 = $l4;
do {
$t31 = ($l4 !== 4294967295);
if ($t31) { break 1; }
$t32 = $l3 + 8; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l8 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l3 + 4; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l7 = unpack('V', $__astroCompiler_M, $t33)[1];
} while (false);
C9246::f9246(($l6 + 8) & 0xFFFFFFFF, $l6, $l7, $l8);
$t34 = $l6 + 8; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$t35 = ((ord($__astroCompiler_M[$t34])) === 0);
if ($t35) { break 4; }
$t36 = $l6 + 9; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
C9211::f9211($l0, $l1, $l2, $l5, ord($__astroCompiler_M[$t36]));
break 13;
} while (false);
C9200::f9200($l0, $l1, $l2, $l5);
break 12;
} while (false);
do {
$t37 = $l5; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$t38 = (((ord($__astroCompiler_M[$t37])) & 14) === 0);
if ($t38) { break 1; }
$t39 = $l6 + 68; $t40 = 6; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
C9024::f9024($l0, $l2, ($l6 + 68) & 0xFFFFFFFF);
break 12;
} while (false);
$l4 = ($l6 + 36) & 0xFFFFFFFF;
C9247::f9247(($l6 + 32) & 0xFFFFFFFF, $l1, $l2, $l5);
do {
do {
$t41 = $l6 + 32; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l3 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = ($l3 === 4294967294);
if ($t42) { break 1; }
$t43 = $l6 + 64; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = $l0 + 32; $t45 = unpack('V', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l6 + 56; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$t47 = $l0 + 24; $t48 = unpack('P', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
__st64($__astroCompiler_M, $t47, $t48);
$t49 = $l4; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
$t50 = $l0 + 4; $t51 = unpack('P', $__astroCompiler_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
__st64($__astroCompiler_M, $t50, $t51);
$t52 = $l4 + 8; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
$t53 = $l0 + 12; $t54 = unpack('P', $__astroCompiler_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
__st64($__astroCompiler_M, $t53, $t54);
$t55 = $l4 + 16; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$t56 = $l0 + 20; $t57 = unpack('V', $__astroCompiler_M, $t55)[1]; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
break 2;
} while (false);
$t58 = $l0 + 4; $t59 = 51; if ($t58 < 0 || $t58 + 1 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255);
$t60 = $l4; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
$t61 = $l6 + 71; $t62 = unpack('P', $__astroCompiler_M, $t60)[1]; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
__st64($__astroCompiler_M, $t61, $t62);
$t63 = $l6 + 68; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
$t64 = $l0 + 5; $t65 = unpack('P', $__astroCompiler_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
__st64($__astroCompiler_M, $t64, $t65);
$t66 = $l4 + 8; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
$t67 = $l6 + 79; $t68 = unpack('P', $__astroCompiler_M, $t66)[1]; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
__st64($__astroCompiler_M, $t67, $t68);
$t69 = $l6 + 76; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
$t70 = $l0 + 13; $t71 = unpack('P', $__astroCompiler_M, $t69)[1]; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
__st64($__astroCompiler_M, $t70, $t71);
$t72 = $l4 + 16; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$t73 = $l6 + 87; $t74 = unpack('V', $__astroCompiler_M, $t72)[1]; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l6 + 83; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
$t76 = $l0 + 20; $t77 = unpack('P', $__astroCompiler_M, $t75)[1]; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
__st64($__astroCompiler_M, $t76, $t77);
} while (false);
$t78 = $l0; $t79 = $l3; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
break 11;
} while (false);
$t80 = $l5; if ($t80 < 0 || $t80 + 2 > $__astroCompiler_N) __oob($t80);
C9224::f9224($l0, $l1, $l2, (ord($__astroCompiler_M[$t80]) | (ord($__astroCompiler_M[$t80 + 1]) << 8)), 0);
break 10;
} while (false);
do {
$t81 = $l5; if ($t81 < 0 || $t81 + 1 > $__astroCompiler_N) __oob($t81);
$t82 = (((ord($__astroCompiler_M[$t81])) & 14) === 0);
if ($t82) { break 1; }
$t83 = $l6 + 68; $t84 = 6; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
C9024::f9024($l0, $l2, ($l6 + 68) & 0xFFFFFFFF);
break 10;
} while (false);
C9248::f9248(($l6 + 68) & 0xFFFFFFFF, $l1, $l3, $l4, $l2);
do {
$t85 = $l6 + 68; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$t86 = ((unpack('V', $__astroCompiler_M, $t85)[1]) === 4294967294);
if ($t86) { break 1; }
__copy($__astroCompiler_M, $l0, ($l6 + 68) & 0xFFFFFFFF, 36);
break 11;
} while (false);
$t87 = $l0 + 4; $t88 = 48; if ($t87 < 0 || $t87 + 1 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255);
$t89 = $l0; $t90 = 4294967294; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l6 + 72; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
$t92 = $l6 + 108; $t93 = unpack('P', $__astroCompiler_M, $t91)[1]; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
__st64($__astroCompiler_M, $t92, $t93);
$t94 = $l6 + 105; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
$t95 = $l0 + 5; $t96 = unpack('P', $__astroCompiler_M, $t94)[1]; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
__st64($__astroCompiler_M, $t95, $t96);
$t97 = $l6 + 80; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
$t98 = $l6 + 116; $t99 = unpack('P', $__astroCompiler_M, $t97)[1]; if ($t98 < 0 || $t98 + 8 > $__astroCompiler_N) __oob($t98);
__st64($__astroCompiler_M, $t98, $t99);
$t100 = $l6 + 113; if ($t100 < 0 || $t100 + 8 > $__astroCompiler_N) __oob($t100);
$t101 = $l0 + 13; $t102 = unpack('P', $__astroCompiler_M, $t100)[1]; if ($t101 < 0 || $t101 + 8 > $__astroCompiler_N) __oob($t101);
__st64($__astroCompiler_M, $t101, $t102);
$t103 = $l6 + 88; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$t104 = $l6 + 124; $t105 = unpack('V', $__astroCompiler_M, $t103)[1]; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l6 + 120; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
$t107 = $l0 + 20; $t108 = unpack('P', $__astroCompiler_M, $t106)[1]; if ($t107 < 0 || $t107 + 8 > $__astroCompiler_N) __oob($t107);
__st64($__astroCompiler_M, $t107, $t108);
break 10;
} while (false);
$t109 = $l5; if ($t109 < 0 || $t109 + 2 > $__astroCompiler_N) __oob($t109);
C9224::f9224($l0, $l1, $l2, (ord($__astroCompiler_M[$t109]) | (ord($__astroCompiler_M[$t109 + 1]) << 8)), 3);
break 8;
} while (false);
$t110 = $l5; if ($t110 < 0 || $t110 + 2 > $__astroCompiler_N) __oob($t110);
C9224::f9224($l0, $l1, $l2, (ord($__astroCompiler_M[$t110]) | (ord($__astroCompiler_M[$t110 + 1]) << 8)), 1);
break 7;
} while (false);
$t111 = $l5; if ($t111 < 0 || $t111 + 2 > $__astroCompiler_N) __oob($t111);
C9224::f9224($l0, $l1, $l2, (ord($__astroCompiler_M[$t111]) | (ord($__astroCompiler_M[$t111 + 1]) << 8)), 4);
break 6;
} while (false);
$t112 = $l5; if ($t112 < 0 || $t112 + 2 > $__astroCompiler_N) __oob($t112);
C9224::f9224($l0, $l1, $l2, (ord($__astroCompiler_M[$t112]) | (ord($__astroCompiler_M[$t112 + 1]) << 8)), 6);
break 5;
} while (false);
$t113 = $l5; if ($t113 < 0 || $t113 + 2 > $__astroCompiler_N) __oob($t113);
C9224::f9224($l0, $l1, $l2, (ord($__astroCompiler_M[$t113]) | (ord($__astroCompiler_M[$t113 + 1]) << 8)), 7);
break 4;
} while (false);
C9212::f9212($l0, $l1, $l2, $l5);
break 3;
} while (false);
C9213::f9213($l0, $l1, $l2, $l5);
break 2;
} while (false);
C9249::f9249($l0, $l1, $l2, $l5);
} while (false);
C305::f305(($l6 + 24) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l6 + 128) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
