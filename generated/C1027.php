<?php
namespace AstroPHP\Internal\Generated;
final class C1027 {
public static function f1027($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$l3 = __mul32($l2, 20);
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$l2 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l5 = $l2;
$l2 = ($l4 + $l5) & 0xFFFFFFFF;
$t3 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l6 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l6 === 0);
if ($t4) { break 1; }
do {
$t5 = $l0 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l6 = ($l6 - (unpack('V', $__astroPHP_M, $t5)[1])) & 0xFFFFFFFF;
$t6 = $l0 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ($l6 < (unpack('V', $__astroPHP_M, $t6)[1]));
if ($t7) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t8 = $l0 + 16; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l2; $t10 = ((unpack('V', $__astroPHP_M, $t8)[1]) + $l6) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
} while (false);
C1029::f1029($l0, ($l2 + 8) & 0xFFFFFFFF);
do {
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$t11 = $l2; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l6 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = ($l6 === 0);
if ($t12) { break 1; }
do {
$t13 = $l0 + 8; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l6 = ($l6 - (unpack('V', $__astroPHP_M, $t13)[1])) & 0xFFFFFFFF;
$t14 = $l0 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ($l6 < (unpack('V', $__astroPHP_M, $t14)[1]));
if ($t15) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t16 = $l0 + 16; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l2; $t18 = ((unpack('V', $__astroPHP_M, $t16)[1]) + $l6) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
$l5 = ($l5 + 20) & 0xFFFFFFFF;
$l2 = $l5;
$t19 = ($l3 !== $l5);
if ($t19) { continue 1; }
break;
}
} while (false);
do {
$t20 = $l1 + 32; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = ((unpack('V', $__astroPHP_M, $t20)[1]) === 0);
if ($t21) { break 1; }
do {
$t22 = $l1 + 24; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l2 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = ($l2 === 0);
if ($t23) { break 1; }
do {
$t24 = $l0 + 8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t24)[1])) & 0xFFFFFFFF;
$t25 = $l0 + 12; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = ($l2 < (unpack('V', $__astroPHP_M, $t25)[1]));
if ($t26) { break 1; }
C1028::f1028($l0, ($l1 + 24) & 0xFFFFFFFF);
break 2;
} while (false);
$t27 = $l0 + 16; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = $l1 + 24; $t29 = ((unpack('V', $__astroPHP_M, $t27)[1]) + $l2) & 0xFFFFFFFF; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
} while (false);
$t30 = $l1 + 28; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l2 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = ($l2 === 0);
if ($t31) { break 1; }
do {
$t32 = $l0 + 8; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t32)[1])) & 0xFFFFFFFF;
$t33 = $l0 + 12; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = ($l2 < (unpack('V', $__astroPHP_M, $t33)[1]));
if ($t34) { break 1; }
C1028::f1028($l0, ($l1 + 28) & 0xFFFFFFFF);
break 2;
} while (false);
$t35 = $l0 + 16; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = $l1 + 28; $t37 = ((unpack('V', $__astroPHP_M, $t35)[1]) + $l2) & 0xFFFFFFFF; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
} while (false);
do {
$t38 = $l1 + 52; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l2 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = ($l2 === 0);
if ($t39) { break 1; }
do {
$t40 = $l2; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l5 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = ($l5 === 0);
if ($t41) { break 1; }
do {
$t42 = $l0 + 8; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l5 = ($l5 - (unpack('V', $__astroPHP_M, $t42)[1])) & 0xFFFFFFFF;
$t43 = $l0 + 12; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = ($l5 < (unpack('V', $__astroPHP_M, $t43)[1]));
if ($t44) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t45 = $l0 + 16; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = $l2; $t47 = ((unpack('V', $__astroPHP_M, $t45)[1]) + $l5) & 0xFFFFFFFF; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
} while (false);
C1030::f1030($l0, ($l2 + 8) & 0xFFFFFFFF);
$t48 = $l2 + 4; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l5 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = ($l5 === 0);
if ($t49) { break 1; }
do {
$t50 = $l0 + 8; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l5 = ($l5 - (unpack('V', $__astroPHP_M, $t50)[1])) & 0xFFFFFFFF;
$t51 = $l0 + 12; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = ($l5 < (unpack('V', $__astroPHP_M, $t51)[1]));
if ($t52) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t53 = $l0 + 16; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l2 + 4; $t55 = ((unpack('V', $__astroPHP_M, $t53)[1]) + $l5) & 0xFFFFFFFF; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
} while (false);
do {
$t56 = $l1 + 56; if ($t56 < 0 || $t56 + 1 > $__astroPHP_N) __oob($t56);
$t57 = ((ord($__astroPHP_M[$t56])) === 255);
if ($t57) { break 1; }
C1029::f1029($l0, ($l1 + 56) & 0xFFFFFFFF);
} while (false);
do {
$t58 = $l1 + 64; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l3 = unpack('V', $__astroPHP_M, $t58)[1];
$t59 = ($l3 === 0);
if ($t59) { break 1; }
do {
$t60 = $l3; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$l2 = unpack('V', $__astroPHP_M, $t60)[1];
$t61 = ($l2 === 0);
if ($t61) { break 1; }
do {
$t62 = $l0 + 8; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t62)[1])) & 0xFFFFFFFF;
$t63 = $l0 + 12; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$t64 = ($l2 < (unpack('V', $__astroPHP_M, $t63)[1]));
if ($t64) { break 1; }
C1028::f1028($l0, $l3);
break 2;
} while (false);
$t65 = $l0 + 16; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$t66 = $l3; $t67 = ((unpack('V', $__astroPHP_M, $t65)[1]) + $l2) & 0xFFFFFFFF; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
} while (false);
do {
$t68 = $l3 + 12; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l2 = unpack('V', $__astroPHP_M, $t68)[1];
$t69 = ($l2 === 0);
if ($t69) { break 1; }
$l2 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
$t70 = $l3 + 8; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l5 = unpack('V', $__astroPHP_M, $t70)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
C1031::f1031($l0, $l5);
$l6 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l2 = $l6;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$t71 = $l6;
if ($t71) { continue 1; }
break;
}
} while (false);
$t72 = $l3 + 4; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l2 = unpack('V', $__astroPHP_M, $t72)[1];
$t73 = ($l2 === 0);
if ($t73) { break 1; }
do {
$t74 = $l0 + 8; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t74)[1])) & 0xFFFFFFFF;
$t75 = $l0 + 12; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$t76 = ($l2 < (unpack('V', $__astroPHP_M, $t75)[1]));
if ($t76) { break 1; }
C1028::f1028($l0, ($l3 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t77 = $l0 + 16; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$t78 = $l3 + 4; $t79 = ((unpack('V', $__astroPHP_M, $t77)[1]) + $l2) & 0xFFFFFFFF; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
} while (false);
do {
$t80 = $l1 + 72; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l2 = unpack('V', $__astroPHP_M, $t80)[1];
$t81 = ($l2 === 0);
if ($t81) { break 1; }
$t82 = $l1 + 68; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l5 = unpack('V', $__astroPHP_M, $t82)[1];
$l7 = ($l5 + (__mul32($l2, 24))) & 0xFFFFFFFF;
$l2 = ($l5 + 24) & 0xFFFFFFFF;
$l5 = $l5;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l2;
do {
$l3 = $l5;
$t83 = $l3; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l2 = unpack('V', $__astroPHP_M, $t83)[1];
$t84 = ($l2 === 0);
if ($t84) { break 1; }
do {
$t85 = $l0 + 8; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t85)[1])) & 0xFFFFFFFF;
$t86 = $l0 + 12; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$t87 = ($l2 < (unpack('V', $__astroPHP_M, $t86)[1]));
if ($t87) { break 1; }
C1028::f1028($l0, $l3);
break 2;
} while (false);
$t88 = $l0 + 16; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$t89 = $l3; $t90 = ((unpack('V', $__astroPHP_M, $t88)[1]) + $l2) & 0xFFFFFFFF; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
} while (false);
C1032::f1032($l0, ($l3 + 8) & 0xFFFFFFFF);
do {
$t91 = $l3 + 16; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$l8 = unpack('V', $__astroPHP_M, $t91)[1];
$t92 = ($l8 === 0);
if ($t92) { break 1; }
do {
$t93 = $l8; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$l2 = unpack('V', $__astroPHP_M, $t93)[1];
$t94 = ($l2 === 0);
if ($t94) { break 1; }
do {
$t95 = $l0 + 8; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t95)[1])) & 0xFFFFFFFF;
$t96 = $l0 + 12; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$t97 = ($l2 < (unpack('V', $__astroPHP_M, $t96)[1]));
if ($t97) { break 1; }
C1028::f1028($l0, $l8);
break 2;
} while (false);
$t98 = $l0 + 16; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$t99 = $l8; $t100 = ((unpack('V', $__astroPHP_M, $t98)[1]) + $l2) & 0xFFFFFFFF; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
} while (false);
do {
$t101 = $l8 + 12; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$l2 = unpack('V', $__astroPHP_M, $t101)[1];
$t102 = ($l2 === 0);
if ($t102) { break 1; }
$l2 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
$t103 = $l8 + 8; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$l5 = unpack('V', $__astroPHP_M, $t103)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
C1031::f1031($l0, $l5);
$l6 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l2 = $l6;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$t104 = $l6;
if ($t104) { continue 1; }
break;
}
} while (false);
$t105 = $l8 + 4; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$l2 = unpack('V', $__astroPHP_M, $t105)[1];
$t106 = ($l2 === 0);
if ($t106) { break 1; }
do {
$t107 = $l0 + 8; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t107)[1])) & 0xFFFFFFFF;
$t108 = $l0 + 12; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$t109 = ($l2 < (unpack('V', $__astroPHP_M, $t108)[1]));
if ($t109) { break 1; }
C1028::f1028($l0, ($l8 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t110 = $l0 + 16; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$t111 = $l8 + 4; $t112 = ((unpack('V', $__astroPHP_M, $t110)[1]) + $l2) & 0xFFFFFFFF; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$__astroPHP_M[$t111] = chr($t112 & 255); $__astroPHP_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroPHP_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroPHP_M[$t111 + 3] = chr(($t112 >> 24) & 255);
} while (false);
do {
$t113 = $l3 + 4; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$l2 = unpack('V', $__astroPHP_M, $t113)[1];
$t114 = ($l2 === 0);
if ($t114) { break 1; }
do {
$t115 = $l0 + 8; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t115)[1])) & 0xFFFFFFFF;
$t116 = $l0 + 12; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$t117 = ($l2 < (unpack('V', $__astroPHP_M, $t116)[1]));
if ($t117) { break 1; }
C1028::f1028($l0, ($l3 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t118 = $l0 + 16; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$t119 = $l3 + 4; $t120 = ((unpack('V', $__astroPHP_M, $t118)[1]) + $l2) & 0xFFFFFFFF; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$__astroPHP_M[$t119] = chr($t120 & 255); $__astroPHP_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroPHP_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroPHP_M[$t119 + 3] = chr(($t120 >> 24) & 255);
} while (false);
$l2 = ($l4 + ((($l4 === $l7)) ? 0 : 24)) & 0xFFFFFFFF;
$l5 = $l4;
$t121 = ($l4 !== $l7);
if ($t121) { continue 1; }
break;
}
} while (false);
do {
$t122 = $l1 + 84; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$l2 = unpack('V', $__astroPHP_M, $t122)[1];
$t123 = $l2; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$l5 = unpack('V', $__astroPHP_M, $t123)[1];
$t124 = ($l5 === 0);
if ($t124) { break 1; }
do {
$t125 = $l0 + 8; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$l5 = ($l5 - (unpack('V', $__astroPHP_M, $t125)[1])) & 0xFFFFFFFF;
$t126 = $l0 + 12; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$t127 = ($l5 < (unpack('V', $__astroPHP_M, $t126)[1]));
if ($t127) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t128 = $l0 + 16; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$t129 = $l2; $t130 = ((unpack('V', $__astroPHP_M, $t128)[1]) + $l5) & 0xFFFFFFFF; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$__astroPHP_M[$t129] = chr($t130 & 255); $__astroPHP_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroPHP_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroPHP_M[$t129 + 3] = chr(($t130 >> 24) & 255);
} while (false);
C1033::f1033($l0, ($l2 + 8) & 0xFFFFFFFF);
do {
$t131 = $l2 + 4; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$l5 = unpack('V', $__astroPHP_M, $t131)[1];
$t132 = ($l5 === 0);
if ($t132) { break 1; }
do {
$t133 = $l0 + 8; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$l5 = ($l5 - (unpack('V', $__astroPHP_M, $t133)[1])) & 0xFFFFFFFF;
$t134 = $l0 + 12; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$t135 = ($l5 < (unpack('V', $__astroPHP_M, $t134)[1]));
if ($t135) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t136 = $l0 + 16; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$t137 = $l2 + 4; $t138 = ((unpack('V', $__astroPHP_M, $t136)[1]) + $l5) & 0xFFFFFFFF; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$__astroPHP_M[$t137] = chr($t138 & 255); $__astroPHP_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroPHP_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroPHP_M[$t137 + 3] = chr(($t138 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
