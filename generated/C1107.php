<?php
namespace AstroPHP\Internal\Generated;
final class C1107 {
public static function f1107($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$t0 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l4;
if ($t2) { break 1; }
$l3 = $l3;
break 2;
} while (false);
$l5 = __mul32($l4, 20);
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l6 = unpack('V', $__astroPHP_M, $t3)[1];
$l4 = 0;
$l7 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l7;
$l3 = $l7;
do {
$l8 = $l4;
$l4 = ($l6 + $l8) & 0xFFFFFFFF;
$t4 = $l4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) <= $l7);
if ($t5) { break 1; }
do {
$t6 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l3 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = ($l3 === 0);
if ($t7) { break 1; }
do {
$t8 = $l0 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t8)[1])) & 0xFFFFFFFF;
$t9 = $l0 + 12; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = ($l3 < (unpack('V', $__astroPHP_M, $t9)[1]));
if ($t10) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t11 = $l0 + 16; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = $l2; $t13 = ((unpack('V', $__astroPHP_M, $t11)[1]) + $l3) & 0xFFFFFFFF; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
} while (false);
do {
$t14 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l3 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = ($l3 === 0);
if ($t15) { break 1; }
do {
$t16 = $l0 + 8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t16)[1])) & 0xFFFFFFFF;
$t17 = $l0 + 12; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = ($l3 < (unpack('V', $__astroPHP_M, $t17)[1]));
if ($t18) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t19 = $l0 + 16; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l1; $t21 = ((unpack('V', $__astroPHP_M, $t19)[1]) + $l3) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
} while (false);
$l3 = 4294967295;
} while (false);
$l3 = $l3;
do {
$t22 = $l4; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l7 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = ($l7 === 0);
if ($t23) { break 1; }
do {
$t24 = $l0 + 8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l7 = ($l7 - (unpack('V', $__astroPHP_M, $t24)[1])) & 0xFFFFFFFF;
$t25 = $l0 + 12; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = ($l7 < (unpack('V', $__astroPHP_M, $t25)[1]));
if ($t26) { break 1; }
C1028::f1028($l0, $l4);
break 2;
} while (false);
$t27 = $l0 + 16; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = $l4; $t29 = ((unpack('V', $__astroPHP_M, $t27)[1]) + $l7) & 0xFFFFFFFF; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
} while (false);
C1029::f1029($l0, ($l4 + 8) & 0xFFFFFFFF);
do {
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$t30 = $l4; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l7 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = ($l7 === 0);
if ($t31) { break 1; }
do {
$t32 = $l0 + 8; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l7 = ($l7 - (unpack('V', $__astroPHP_M, $t32)[1])) & 0xFFFFFFFF;
$t33 = $l0 + 12; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = ($l7 < (unpack('V', $__astroPHP_M, $t33)[1]));
if ($t34) { break 1; }
C1028::f1028($l0, $l4);
break 2;
} while (false);
$t35 = $l0 + 16; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = $l4; $t37 = ((unpack('V', $__astroPHP_M, $t35)[1]) + $l7) & 0xFFFFFFFF; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
} while (false);
$l8 = ($l8 + 20) & 0xFFFFFFFF;
$l4 = $l8;
$l7 = $l3;
$l3 = $l3;
$t38 = ($l5 !== $l8);
if ($t38) { continue 1; }
break;
}
} while (false);
do {
$t39 = ($l3 === 4294967295);
if ($t39) { break 1; }
do {
$t40 = $l2; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l4 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = ($l4 === 0);
if ($t41) { break 1; }
do {
$t42 = $l0 + 8; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t42)[1])) & 0xFFFFFFFF;
$t43 = $l0 + 12; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = ($l4 < (unpack('V', $__astroPHP_M, $t43)[1]));
if ($t44) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t45 = $l0 + 16; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = $l2; $t47 = ((unpack('V', $__astroPHP_M, $t45)[1]) + $l4) & 0xFFFFFFFF; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
} while (false);
$t48 = $l1; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l4 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = ($l4 === 0);
if ($t49) { break 1; }
do {
$t50 = $l0 + 8; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t50)[1])) & 0xFFFFFFFF;
$t51 = $l0 + 12; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = ($l4 < (unpack('V', $__astroPHP_M, $t51)[1]));
if ($t52) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t53 = $l0 + 16; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l1; $t55 = ((unpack('V', $__astroPHP_M, $t53)[1]) + $l4) & 0xFFFFFFFF; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
} while (false);
do {
$t56 = $l1 + 32; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = ((unpack('V', $__astroPHP_M, $t56)[1]) === 0);
if ($t57) { break 1; }
do {
$t58 = $l1 + 24; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l4 = unpack('V', $__astroPHP_M, $t58)[1];
$t59 = ($l4 === 0);
if ($t59) { break 1; }
do {
$t60 = $l0 + 8; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t60)[1])) & 0xFFFFFFFF;
$t61 = $l0 + 12; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = ($l4 < (unpack('V', $__astroPHP_M, $t61)[1]));
if ($t62) { break 1; }
C1028::f1028($l0, ($l1 + 24) & 0xFFFFFFFF);
break 2;
} while (false);
$t63 = $l0 + 16; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$t64 = $l1 + 24; $t65 = ((unpack('V', $__astroPHP_M, $t63)[1]) + $l4) & 0xFFFFFFFF; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
} while (false);
$t66 = $l1 + 28; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l4 = unpack('V', $__astroPHP_M, $t66)[1];
$t67 = ($l4 === 0);
if ($t67) { break 1; }
do {
$t68 = $l0 + 8; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t68)[1])) & 0xFFFFFFFF;
$t69 = $l0 + 12; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$t70 = ($l4 < (unpack('V', $__astroPHP_M, $t69)[1]));
if ($t70) { break 1; }
C1028::f1028($l0, ($l1 + 28) & 0xFFFFFFFF);
break 2;
} while (false);
$t71 = $l0 + 16; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = $l1 + 28; $t73 = ((unpack('V', $__astroPHP_M, $t71)[1]) + $l4) & 0xFFFFFFFF; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
} while (false);
do {
$t74 = $l1 + 52; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l4 = unpack('V', $__astroPHP_M, $t74)[1];
$t75 = ($l4 === 0);
if ($t75) { break 1; }
do {
$t76 = $l4; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l3 = unpack('V', $__astroPHP_M, $t76)[1];
$t77 = ($l3 === 0);
if ($t77) { break 1; }
do {
$t78 = $l0 + 8; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t78)[1])) & 0xFFFFFFFF;
$t79 = $l0 + 12; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$t80 = ($l3 < (unpack('V', $__astroPHP_M, $t79)[1]));
if ($t80) { break 1; }
C1028::f1028($l0, $l4);
break 2;
} while (false);
$t81 = $l0 + 16; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$t82 = $l4; $t83 = ((unpack('V', $__astroPHP_M, $t81)[1]) + $l3) & 0xFFFFFFFF; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255); $__astroPHP_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroPHP_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroPHP_M[$t82 + 3] = chr(($t83 >> 24) & 255);
} while (false);
C1030::f1030($l0, ($l4 + 8) & 0xFFFFFFFF);
$t84 = $l4 + 4; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l3 = unpack('V', $__astroPHP_M, $t84)[1];
$t85 = ($l3 === 0);
if ($t85) { break 1; }
do {
$t86 = $l0 + 8; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t86)[1])) & 0xFFFFFFFF;
$t87 = $l0 + 12; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$t88 = ($l3 < (unpack('V', $__astroPHP_M, $t87)[1]));
if ($t88) { break 1; }
C1028::f1028($l0, ($l4 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t89 = $l0 + 16; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$t90 = $l4 + 4; $t91 = ((unpack('V', $__astroPHP_M, $t89)[1]) + $l3) & 0xFFFFFFFF; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255); $__astroPHP_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroPHP_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroPHP_M[$t90 + 3] = chr(($t91 >> 24) & 255);
} while (false);
do {
$t92 = $l1 + 56; if ($t92 < 0 || $t92 + 1 > $__astroPHP_N) __oob($t92);
$t93 = ((ord($__astroPHP_M[$t92])) === 255);
if ($t93) { break 1; }
C1029::f1029($l0, ($l1 + 56) & 0xFFFFFFFF);
} while (false);
do {
$t94 = $l1 + 64; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$l8 = unpack('V', $__astroPHP_M, $t94)[1];
$t95 = ($l8 === 0);
if ($t95) { break 1; }
do {
$t96 = $l8; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$l4 = unpack('V', $__astroPHP_M, $t96)[1];
$t97 = ($l4 === 0);
if ($t97) { break 1; }
do {
$t98 = $l0 + 8; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t98)[1])) & 0xFFFFFFFF;
$t99 = $l0 + 12; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$t100 = ($l4 < (unpack('V', $__astroPHP_M, $t99)[1]));
if ($t100) { break 1; }
C1028::f1028($l0, $l8);
break 2;
} while (false);
$t101 = $l0 + 16; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$t102 = $l8; $t103 = ((unpack('V', $__astroPHP_M, $t101)[1]) + $l4) & 0xFFFFFFFF; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroPHP_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroPHP_M[$t102 + 3] = chr(($t103 >> 24) & 255);
} while (false);
do {
$t104 = $l8 + 12; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$l4 = unpack('V', $__astroPHP_M, $t104)[1];
$t105 = ($l4 === 0);
if ($t105) { break 1; }
$l4 = ($l4 << (3 & 31)) & 0xFFFFFFFF;
$t106 = $l8 + 8; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$l3 = unpack('V', $__astroPHP_M, $t106)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C1031::f1031($l0, $l3);
$l7 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l4 = $l7;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t107 = $l7;
if ($t107) { continue 1; }
break;
}
} while (false);
$t108 = $l8 + 4; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$l4 = unpack('V', $__astroPHP_M, $t108)[1];
$t109 = ($l4 === 0);
if ($t109) { break 1; }
do {
$t110 = $l0 + 8; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t110)[1])) & 0xFFFFFFFF;
$t111 = $l0 + 12; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$t112 = ($l4 < (unpack('V', $__astroPHP_M, $t111)[1]));
if ($t112) { break 1; }
C1028::f1028($l0, ($l8 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t113 = $l0 + 16; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$t114 = $l8 + 4; $t115 = ((unpack('V', $__astroPHP_M, $t113)[1]) + $l4) & 0xFFFFFFFF; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$__astroPHP_M[$t114] = chr($t115 & 255); $__astroPHP_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroPHP_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroPHP_M[$t114 + 3] = chr(($t115 >> 24) & 255);
} while (false);
do {
$t116 = $l1 + 72; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$l4 = unpack('V', $__astroPHP_M, $t116)[1];
$t117 = ($l4 === 0);
if ($t117) { break 1; }
$t118 = $l1 + 68; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$l3 = unpack('V', $__astroPHP_M, $t118)[1];
$l9 = ($l3 + (__mul32($l4, 24))) & 0xFFFFFFFF;
$l4 = ($l3 + 24) & 0xFFFFFFFF;
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l4;
do {
$l8 = $l3;
$t119 = $l8; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$l4 = unpack('V', $__astroPHP_M, $t119)[1];
$t120 = ($l4 === 0);
if ($t120) { break 1; }
do {
$t121 = $l0 + 8; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t121)[1])) & 0xFFFFFFFF;
$t122 = $l0 + 12; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$t123 = ($l4 < (unpack('V', $__astroPHP_M, $t122)[1]));
if ($t123) { break 1; }
C1028::f1028($l0, $l8);
break 2;
} while (false);
$t124 = $l0 + 16; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$t125 = $l8; $t126 = ((unpack('V', $__astroPHP_M, $t124)[1]) + $l4) & 0xFFFFFFFF; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$__astroPHP_M[$t125] = chr($t126 & 255); $__astroPHP_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroPHP_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroPHP_M[$t125 + 3] = chr(($t126 >> 24) & 255);
} while (false);
C1032::f1032($l0, ($l8 + 8) & 0xFFFFFFFF);
do {
$t127 = $l8 + 16; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$l6 = unpack('V', $__astroPHP_M, $t127)[1];
$t128 = ($l6 === 0);
if ($t128) { break 1; }
do {
$t129 = $l6; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$l4 = unpack('V', $__astroPHP_M, $t129)[1];
$t130 = ($l4 === 0);
if ($t130) { break 1; }
do {
$t131 = $l0 + 8; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t131)[1])) & 0xFFFFFFFF;
$t132 = $l0 + 12; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$t133 = ($l4 < (unpack('V', $__astroPHP_M, $t132)[1]));
if ($t133) { break 1; }
C1028::f1028($l0, $l6);
break 2;
} while (false);
$t134 = $l0 + 16; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$t135 = $l6; $t136 = ((unpack('V', $__astroPHP_M, $t134)[1]) + $l4) & 0xFFFFFFFF; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$__astroPHP_M[$t135] = chr($t136 & 255); $__astroPHP_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroPHP_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroPHP_M[$t135 + 3] = chr(($t136 >> 24) & 255);
} while (false);
do {
$t137 = $l6 + 12; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$l4 = unpack('V', $__astroPHP_M, $t137)[1];
$t138 = ($l4 === 0);
if ($t138) { break 1; }
$l4 = ($l4 << (3 & 31)) & 0xFFFFFFFF;
$t139 = $l6 + 8; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$l3 = unpack('V', $__astroPHP_M, $t139)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C1031::f1031($l0, $l3);
$l7 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l4 = $l7;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t140 = $l7;
if ($t140) { continue 1; }
break;
}
} while (false);
$t141 = $l6 + 4; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$l4 = unpack('V', $__astroPHP_M, $t141)[1];
$t142 = ($l4 === 0);
if ($t142) { break 1; }
do {
$t143 = $l0 + 8; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t143)[1])) & 0xFFFFFFFF;
$t144 = $l0 + 12; if ($t144 < 0 || $t144 + 4 > $__astroPHP_N) __oob($t144);
$t145 = ($l4 < (unpack('V', $__astroPHP_M, $t144)[1]));
if ($t145) { break 1; }
C1028::f1028($l0, ($l6 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t146 = $l0 + 16; if ($t146 < 0 || $t146 + 4 > $__astroPHP_N) __oob($t146);
$t147 = $l6 + 4; $t148 = ((unpack('V', $__astroPHP_M, $t146)[1]) + $l4) & 0xFFFFFFFF; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$__astroPHP_M[$t147] = chr($t148 & 255); $__astroPHP_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroPHP_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroPHP_M[$t147 + 3] = chr(($t148 >> 24) & 255);
} while (false);
do {
$t149 = $l8 + 4; if ($t149 < 0 || $t149 + 4 > $__astroPHP_N) __oob($t149);
$l4 = unpack('V', $__astroPHP_M, $t149)[1];
$t150 = ($l4 === 0);
if ($t150) { break 1; }
do {
$t151 = $l0 + 8; if ($t151 < 0 || $t151 + 4 > $__astroPHP_N) __oob($t151);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t151)[1])) & 0xFFFFFFFF;
$t152 = $l0 + 12; if ($t152 < 0 || $t152 + 4 > $__astroPHP_N) __oob($t152);
$t153 = ($l4 < (unpack('V', $__astroPHP_M, $t152)[1]));
if ($t153) { break 1; }
C1028::f1028($l0, ($l8 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t154 = $l0 + 16; if ($t154 < 0 || $t154 + 4 > $__astroPHP_N) __oob($t154);
$t155 = $l8 + 4; $t156 = ((unpack('V', $__astroPHP_M, $t154)[1]) + $l4) & 0xFFFFFFFF; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$__astroPHP_M[$t155] = chr($t156 & 255); $__astroPHP_M[$t155 + 1] = chr(($t156 >> 8) & 255); $__astroPHP_M[$t155 + 2] = chr(($t156 >> 16) & 255); $__astroPHP_M[$t155 + 3] = chr(($t156 >> 24) & 255);
} while (false);
$l4 = ($l5 + ((($l5 === $l9)) ? 0 : 24)) & 0xFFFFFFFF;
$l3 = $l5;
$t157 = ($l5 !== $l9);
if ($t157) { continue 1; }
break;
}
} while (false);
do {
$t158 = $l1 + 84; if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
$l4 = unpack('V', $__astroPHP_M, $t158)[1];
$t159 = $l4; if ($t159 < 0 || $t159 + 4 > $__astroPHP_N) __oob($t159);
$l3 = unpack('V', $__astroPHP_M, $t159)[1];
$t160 = ($l3 === 0);
if ($t160) { break 1; }
do {
$t161 = $l0 + 8; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t161)[1])) & 0xFFFFFFFF;
$t162 = $l0 + 12; if ($t162 < 0 || $t162 + 4 > $__astroPHP_N) __oob($t162);
$t163 = ($l3 < (unpack('V', $__astroPHP_M, $t162)[1]));
if ($t163) { break 1; }
C1028::f1028($l0, $l4);
break 2;
} while (false);
$t164 = $l0 + 16; if ($t164 < 0 || $t164 + 4 > $__astroPHP_N) __oob($t164);
$t165 = $l4; $t166 = ((unpack('V', $__astroPHP_M, $t164)[1]) + $l3) & 0xFFFFFFFF; if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$__astroPHP_M[$t165] = chr($t166 & 255); $__astroPHP_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroPHP_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroPHP_M[$t165 + 3] = chr(($t166 >> 24) & 255);
} while (false);
C1033::f1033($l0, ($l4 + 8) & 0xFFFFFFFF);
do {
$t167 = $l4 + 4; if ($t167 < 0 || $t167 + 4 > $__astroPHP_N) __oob($t167);
$l3 = unpack('V', $__astroPHP_M, $t167)[1];
$t168 = ($l3 === 0);
if ($t168) { break 1; }
do {
$t169 = $l0 + 8; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t169)[1])) & 0xFFFFFFFF;
$t170 = $l0 + 12; if ($t170 < 0 || $t170 + 4 > $__astroPHP_N) __oob($t170);
$t171 = ($l3 < (unpack('V', $__astroPHP_M, $t170)[1]));
if ($t171) { break 1; }
C1028::f1028($l0, ($l4 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t172 = $l0 + 16; if ($t172 < 0 || $t172 + 4 > $__astroPHP_N) __oob($t172);
$t173 = $l4 + 4; $t174 = ((unpack('V', $__astroPHP_M, $t172)[1]) + $l3) & 0xFFFFFFFF; if ($t173 < 0 || $t173 + 4 > $__astroPHP_N) __oob($t173);
$__astroPHP_M[$t173] = chr($t174 & 255); $__astroPHP_M[$t173 + 1] = chr(($t174 >> 8) & 255); $__astroPHP_M[$t173 + 2] = chr(($t174 >> 16) & 255); $__astroPHP_M[$t173 + 3] = chr(($t174 >> 24) & 255);
} while (false);
do {
$t175 = $l1 + 4; if ($t175 < 0 || $t175 + 4 > $__astroPHP_N) __oob($t175);
$l4 = unpack('V', $__astroPHP_M, $t175)[1];
$t176 = ($l4 === 0);
if ($t176) { break 1; }
do {
$t177 = $l0 + 8; if ($t177 < 0 || $t177 + 4 > $__astroPHP_N) __oob($t177);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t177)[1])) & 0xFFFFFFFF;
$t178 = $l0 + 12; if ($t178 < 0 || $t178 + 4 > $__astroPHP_N) __oob($t178);
$t179 = ($l4 < (unpack('V', $__astroPHP_M, $t178)[1]));
if ($t179) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t180 = $l0 + 16; if ($t180 < 0 || $t180 + 4 > $__astroPHP_N) __oob($t180);
$t181 = $l1 + 4; $t182 = ((unpack('V', $__astroPHP_M, $t180)[1]) + $l4) & 0xFFFFFFFF; if ($t181 < 0 || $t181 + 4 > $__astroPHP_N) __oob($t181);
$__astroPHP_M[$t181] = chr($t182 & 255); $__astroPHP_M[$t181 + 1] = chr(($t182 >> 8) & 255); $__astroPHP_M[$t181 + 2] = chr(($t182 >> 16) & 255); $__astroPHP_M[$t181 + 3] = chr(($t182 >> 24) & 255);
} while (false);
do {
$t183 = $l2 + 4; if ($t183 < 0 || $t183 + 4 > $__astroPHP_N) __oob($t183);
$l4 = unpack('V', $__astroPHP_M, $t183)[1];
$t184 = ($l4 === 0);
if ($t184) { break 1; }
do {
$t185 = $l0 + 8; if ($t185 < 0 || $t185 + 4 > $__astroPHP_N) __oob($t185);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t185)[1])) & 0xFFFFFFFF;
$t186 = $l0 + 12; if ($t186 < 0 || $t186 + 4 > $__astroPHP_N) __oob($t186);
$t187 = ($l4 < (unpack('V', $__astroPHP_M, $t186)[1]));
if ($t187) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t188 = $l0 + 16; if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
$t189 = $l2 + 4; $t190 = ((unpack('V', $__astroPHP_M, $t188)[1]) + $l4) & 0xFFFFFFFF; if ($t189 < 0 || $t189 + 4 > $__astroPHP_N) __oob($t189);
$__astroPHP_M[$t189] = chr($t190 & 255); $__astroPHP_M[$t189 + 1] = chr(($t190 >> 8) & 255); $__astroPHP_M[$t189 + 2] = chr(($t190 >> 16) & 255); $__astroPHP_M[$t189 + 3] = chr(($t190 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
