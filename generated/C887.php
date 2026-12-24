<?php
namespace AstroPHP\Internal\Generated;
final class C887 {
public static function f887($l0, $l1) {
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
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
C886::f886(($l2 + 76) & 0xFFFFFFFF, $l1);
do {
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$t2 = (((((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF)) & 255) !== 99);
if ($t2) { break 1; }
$t3 = $l1 + 288; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$t4 = $l1 + 548; $t5 = __shru64((unpack('P', $__astroPHP_M, $t3)[1]), 32); if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
C151::f151(($l2 + 48) & 0xFFFFFFFF, $l1);
$t6 = $l2 + 48; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l11 = unpack('P', $__astroPHP_M, $t6)[1];
$t7 = $l2 + 56; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$t8 = $l1 + 296; $t9 = unpack('P', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
__st64($__astroPHP_M, $t8, $t9);
$t10 = $l1 + 288; $t11 = $l11; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
C886::f886(($l2 + 28) & 0xFFFFFFFF, $l1);
$t12 = $l1 + 548; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l4 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l1 + 544; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l5 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l2 + 92; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l2 + 64; $t16 = unpack('V', $__astroPHP_M, $t14)[1]; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l2 + 84; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$t18 = $l2 + 56; $t19 = unpack('P', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
$t20 = $l2 + 76; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$t21 = $l2 + 48; $t22 = unpack('P', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
do {
do {
$t23 = $l5 + 8; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l6 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l6 + 16; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l7 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = ($l7 >= 52);
if ($t25) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l7 = (($l7 + 4294967244) & 0xFFFFFFFF) & 4294967292;
$t26 = $l6; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = ($l7 < (unpack('V', $__astroPHP_M, $t26)[1]));
if ($t27) { break 1; }
$t28 = $l6 + 16; $t29 = $l7; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$l1 = $l7;
} while (false);
$l6 = $l1;
$l1 = $l6;
do {
$t30 = $l6;
if ($t30) { break 1; }
$t31 = C1786::f1786($l5, 4, 52);
$l1 = $t31;
} while (false);
$l1 = $l1;
$t32 = ($l1 === 0);
if ($t32) { break 3; }
$t33 = $l1 + 4; $t34 = $l4; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l1; $t36 = $l3; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l2 + 48; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$t38 = $l1 + 8; $t39 = unpack('P', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
$t40 = $l2 + 56; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
$t41 = $l1 + 16; $t42 = unpack('P', $__astroPHP_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
__st64($__astroPHP_M, $t41, $t42);
$t43 = $l1 + 48; $t44 = 4294967295; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l2 + 64; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = $l1 + 24; $t47 = unpack('V', $__astroPHP_M, $t45)[1]; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l2 + 28; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
$t49 = $l1 + 28; $t50 = unpack('P', $__astroPHP_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
__st64($__astroPHP_M, $t49, $t50);
$t51 = $l2 + 36; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
$t52 = $l1 + 36; $t53 = unpack('P', $__astroPHP_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
$t54 = $l2 + 44; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = $l1 + 44; $t56 = unpack('V', $__astroPHP_M, $t54)[1]; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$l5 = 2;
$l1 = $l1;
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t57 = $l1 + 296; if ($t57 < 0 || $t57 + 1 > $__astroPHP_N) __oob($t57);
$t58 = ((ord($__astroPHP_M[$t57])) === 101);
if ($t58) { break 1; }
$t59 = $l1 + 312; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$t60 = unpack('V', $__astroPHP_M, $t59)[1];
if ($t60) { break 2; }
$t61 = $l2 + 88; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l3 = unpack('V', $__astroPHP_M, $t61)[1];
$t62 = ($l3 === 0);
if ($t62) { break 3; }
$t63 = $l2 + 84; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l5 = unpack('V', $__astroPHP_M, $t63)[1];
$t64 = $l5; if ($t64 < 0 || $t64 + 1 > $__astroPHP_N) __oob($t64);
$t65 = (((((ord($__astroPHP_M[$t64])) + 4294967199) & 0xFFFFFFFF) & 255) < 26);
if ($t65) { break 5; }
do {
$t66 = ($l3 < 8);
if ($t66) { break 1; }
C1908::f1908(($l2 + 8) & 0xFFFFFFFF, 45, $l5, $l3);
$t67 = $l2 + 8; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l4 = unpack('V', $__astroPHP_M, $t67)[1];
$l6 = $l4;
$t68 = ($l4 !== 1);
if ($t68) { break 7; }
break 5;
} while (false);
$l6 = 1;
$t69 = $l5; if ($t69 < 0 || $t69 + 1 > $__astroPHP_N) __oob($t69);
$t70 = ((ord($__astroPHP_M[$t69])) === 45);
if ($t70) { break 4; }
$t71 = ($l3 === 1);
if ($t71) { break 6; }
do {
$t72 = $l5 + 1; if ($t72 < 0 || $t72 + 1 > $__astroPHP_N) __oob($t72);
$t73 = ((ord($__astroPHP_M[$t72])) !== 45);
if ($t73) { break 1; }
$l6 = 1;
break 5;
} while (false);
$t74 = ($l3 === 2);
if ($t74) { break 6; }
do {
$t75 = $l5 + 2; if ($t75 < 0 || $t75 + 1 > $__astroPHP_N) __oob($t75);
$t76 = ((ord($__astroPHP_M[$t75])) !== 45);
if ($t76) { break 1; }
$l6 = 1;
break 5;
} while (false);
$t77 = ($l3 === 3);
if ($t77) { break 6; }
do {
$t78 = $l5 + 3; if ($t78 < 0 || $t78 + 1 > $__astroPHP_N) __oob($t78);
$t79 = ((ord($__astroPHP_M[$t78])) !== 45);
if ($t79) { break 1; }
$l6 = 1;
break 5;
} while (false);
$t80 = ($l3 === 4);
if ($t80) { break 6; }
do {
$t81 = $l5 + 4; if ($t81 < 0 || $t81 + 1 > $__astroPHP_N) __oob($t81);
$t82 = ((ord($__astroPHP_M[$t81])) !== 45);
if ($t82) { break 1; }
$l6 = 1;
break 5;
} while (false);
$t83 = ($l3 === 5);
if ($t83) { break 6; }
do {
$t84 = $l5 + 5; if ($t84 < 0 || $t84 + 1 > $__astroPHP_N) __oob($t84);
$t85 = ((ord($__astroPHP_M[$t84])) !== 45);
if ($t85) { break 1; }
$l6 = 1;
break 5;
} while (false);
$t86 = ($l3 === 6);
if ($t86) { break 6; }
$l6 = 1;
$t87 = $l5 + 6; if ($t87 < 0 || $t87 + 1 > $__astroPHP_N) __oob($t87);
$t88 = ((ord($__astroPHP_M[$t87])) === 45);
if ($t88) { break 4; }
break 6;
} while (false);
$l5 = 3;
$t89 = C888::f888($l1, $l3, ($l2 + 76) & 0xFFFFFFFF);
$l1 = $t89;
break 9;
} while (false);
$t90 = $l1 + 544; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
C1607::f1607(($l2 + 16) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t90)[1]);
$t91 = $l2 + 16; if ($t91 < 0 || $t91 + 1 > $__astroPHP_N) __oob($t91);
$l5 = ord($__astroPHP_M[$t91]);
$t92 = $l2 + 20; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$l1 = unpack('V', $__astroPHP_M, $t92)[1];
break 8;
} while (false);
C1881::f1881(0, 0, 1082268);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t93 = ($l6 !== 1);
if ($t93) { break 2; }
} while (false);
do {
$t94 = ($l3 !== 4);
if ($t94) { break 1; }
$t95 = $l5; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$t96 = ((unpack('V', $__astroPHP_M, $t95)[1]) === 1936287860);
if ($t96) { break 5; }
} while (false);
$t97 = $l1 + 544; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$l6 = unpack('V', $__astroPHP_M, $t97)[1];
$t98 = $l6 + 8; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$l5 = unpack('V', $__astroPHP_M, $t98)[1];
$t99 = $l5 + 16; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$l3 = unpack('V', $__astroPHP_M, $t99)[1];
$t100 = ($l3 >= 20);
if ($t100) { break 2; }
$l1 = 0;
break 3;
} while (false);
$t101 = $l1 + 544; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$l3 = unpack('V', $__astroPHP_M, $t101)[1];
$t102 = $l2 + 80; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$l4 = unpack('V', $__astroPHP_M, $t102)[1];
$t103 = $l2 + 76; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$l7 = unpack('V', $__astroPHP_M, $t103)[1];
$t104 = $l2 + 88; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$l8 = unpack('V', $__astroPHP_M, $t104)[1];
$t105 = C249::f249($l5, $l8);
$l9 = $t105;
do {
do {
$t106 = $l3 + 8; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$l6 = unpack('V', $__astroPHP_M, $t106)[1];
$t107 = $l6 + 16; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$l10 = unpack('V', $__astroPHP_M, $t107)[1];
$t108 = ($l10 >= 28);
if ($t108) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l10 = (($l10 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t109 = $l6; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$t110 = ($l10 < (unpack('V', $__astroPHP_M, $t109)[1]));
if ($t110) { break 1; }
$t111 = $l6 + 16; $t112 = $l10; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$__astroPHP_M[$t111] = chr($t112 & 255); $__astroPHP_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroPHP_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroPHP_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$l1 = $l10;
} while (false);
$l6 = $l1;
$l1 = $l6;
do {
$t113 = $l6;
if ($t113) { break 1; }
$t114 = C1786::f1786($l3, 4, 28);
$l1 = $t114;
} while (false);
$l1 = $l1;
$t115 = ($l1 === 0);
if ($t115) { break 5; }
$t116 = $l1 + 20; $t117 = 4294967295; if ($t116 < 0 || $t116 + 8 > $__astroPHP_N) __oob($t116);
__st64($__astroPHP_M, $t116, $t117);
$t118 = $l1 + 16; $t119 = $l9; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255); $__astroPHP_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroPHP_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroPHP_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l1 + 12; $t121 = $l8; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255); $__astroPHP_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroPHP_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroPHP_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l1 + 8; $t123 = $l5; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$__astroPHP_M[$t122] = chr($t123 & 255); $__astroPHP_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroPHP_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroPHP_M[$t122 + 3] = chr(($t123 >> 24) & 255);
$t124 = $l1 + 4; $t125 = $l4; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$__astroPHP_M[$t124] = chr($t125 & 255); $__astroPHP_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroPHP_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroPHP_M[$t124 + 3] = chr(($t125 >> 24) & 255);
$t126 = $l1; $t127 = $l7; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$__astroPHP_M[$t126] = chr($t127 & 255); $__astroPHP_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroPHP_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroPHP_M[$t126 + 3] = chr(($t127 >> 24) & 255);
$l5 = 1;
$l1 = $l1;
break 4;
} while (false);
$l1 = 0;
$l3 = (($l3 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t128 = $l5; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$t129 = ($l3 < (unpack('V', $__astroPHP_M, $t128)[1]));
if ($t129) { break 1; }
$t130 = $l5 + 16; $t131 = $l3; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$__astroPHP_M[$t130] = chr($t131 & 255); $__astroPHP_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroPHP_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroPHP_M[$t130 + 3] = chr(($t131 >> 24) & 255);
$l1 = $l3;
} while (false);
$l5 = $l1;
$l1 = $l5;
do {
$t132 = $l5;
if ($t132) { break 1; }
$t133 = C1786::f1786($l6, 4, 20);
$l1 = $t133;
} while (false);
$l1 = $l1;
$t134 = ($l1 === 0);
if ($t134) { break 3; }
$t135 = $l2 + 76; if ($t135 < 0 || $t135 + 8 > $__astroPHP_N) __oob($t135);
$l11 = unpack('P', $__astroPHP_M, $t135)[1];
$t136 = $l2 + 84; if ($t136 < 0 || $t136 + 8 > $__astroPHP_N) __oob($t136);
$l12 = unpack('P', $__astroPHP_M, $t136)[1];
$t137 = $l2 + 92; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$t138 = $l1 + 16; $t139 = unpack('V', $__astroPHP_M, $t137)[1]; if ($t138 < 0 || $t138 + 4 > $__astroPHP_N) __oob($t138);
$__astroPHP_M[$t138] = chr($t139 & 255); $__astroPHP_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroPHP_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroPHP_M[$t138 + 3] = chr(($t139 >> 24) & 255);
$t140 = $l1 + 8; $t141 = $l12; if ($t140 < 0 || $t140 + 8 > $__astroPHP_N) __oob($t140);
__st64($__astroPHP_M, $t140, $t141);
$t142 = $l1; $t143 = $l11; if ($t142 < 0 || $t142 + 8 > $__astroPHP_N) __oob($t142);
__st64($__astroPHP_M, $t142, $t143);
$l5 = 0;
$l1 = $l1;
break 2;
} while (false);
do {
do {
$t144 = $l1 + 544; if ($t144 < 0 || $t144 + 4 > $__astroPHP_N) __oob($t144);
$l4 = unpack('V', $__astroPHP_M, $t144)[1];
$t145 = $l4 + 8; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$l5 = unpack('V', $__astroPHP_M, $t145)[1];
$t146 = $l5 + 16; if ($t146 < 0 || $t146 + 4 > $__astroPHP_N) __oob($t146);
$l3 = unpack('V', $__astroPHP_M, $t146)[1];
$t147 = ($l3 >= 12);
if ($t147) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l3 = (($l3 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t148 = $l5; if ($t148 < 0 || $t148 + 4 > $__astroPHP_N) __oob($t148);
$t149 = ($l3 < (unpack('V', $__astroPHP_M, $t148)[1]));
if ($t149) { break 1; }
$t150 = $l5 + 16; $t151 = $l3; if ($t150 < 0 || $t150 + 4 > $__astroPHP_N) __oob($t150);
$__astroPHP_M[$t150] = chr($t151 & 255); $__astroPHP_M[$t150 + 1] = chr(($t151 >> 8) & 255); $__astroPHP_M[$t150 + 2] = chr(($t151 >> 16) & 255); $__astroPHP_M[$t150 + 3] = chr(($t151 >> 24) & 255);
$l1 = $l3;
} while (false);
$t152 = $l2 + 80; if ($t152 < 0 || $t152 + 4 > $__astroPHP_N) __oob($t152);
$l3 = unpack('V', $__astroPHP_M, $t152)[1];
$t153 = $l2 + 76; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$l6 = unpack('V', $__astroPHP_M, $t153)[1];
$l5 = $l1;
$l1 = $l5;
do {
$t154 = $l5;
if ($t154) { break 1; }
$t155 = C1786::f1786($l4, 4, 12);
$l1 = $t155;
} while (false);
$l1 = $l1;
$t156 = ($l1 === 0);
if ($t156) { break 2; }
$t157 = $l1 + 8; $t158 = 4294967295; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$__astroPHP_M[$t157] = chr($t158 & 255); $__astroPHP_M[$t157 + 1] = chr(($t158 >> 8) & 255); $__astroPHP_M[$t157 + 2] = chr(($t158 >> 16) & 255); $__astroPHP_M[$t157 + 3] = chr(($t158 >> 24) & 255);
$t159 = $l1 + 4; $t160 = $l3; if ($t159 < 0 || $t159 + 4 > $__astroPHP_N) __oob($t159);
$__astroPHP_M[$t159] = chr($t160 & 255); $__astroPHP_M[$t159 + 1] = chr(($t160 >> 8) & 255); $__astroPHP_M[$t159 + 2] = chr(($t160 >> 16) & 255); $__astroPHP_M[$t159 + 3] = chr(($t160 >> 24) & 255);
$t161 = $l1; $t162 = $l6; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$__astroPHP_M[$t161] = chr($t162 & 255); $__astroPHP_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroPHP_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroPHP_M[$t161 + 3] = chr(($t162 >> 24) & 255);
$l5 = 4;
$l1 = $l1;
} while (false);
$t163 = $l0; $t164 = $l5; if ($t163 < 0 || $t163 + 1 > $__astroPHP_N) __oob($t163);
$__astroPHP_M[$t163] = chr($t164 & 255);
$t165 = $l0 + 4; $t166 = $l1; if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$__astroPHP_M[$t165] = chr($t166 & 255); $__astroPHP_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroPHP_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroPHP_M[$t165 + 3] = chr(($t166 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 96) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
