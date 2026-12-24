<?php
namespace AstroPHP\Internal\Generated;
final class C919 {
public static function f919($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l11 = unpack('P', $__astroPHP_M, $t0)[1];
C886::f886(($l2 + 28) & 0xFFFFFFFF, $l1);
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
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ((ord($__astroPHP_M[$t1])) === 101);
if ($t2) { break 1; }
$t3 = $l1 + 312; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = unpack('V', $__astroPHP_M, $t3)[1];
if ($t4) { break 2; }
$t5 = $l2 + 40; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l3 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = ($l3 === 0);
if ($t6) { break 3; }
$t7 = $l2 + 36; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l4 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l4; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$t9 = (((((ord($__astroPHP_M[$t8])) + 4294967199) & 0xFFFFFFFF) & 255) < 26);
if ($t9) { break 5; }
do {
$t10 = ($l3 < 8);
if ($t10) { break 1; }
C1908::f1908(($l2 + 8) & 0xFFFFFFFF, 45, $l4, $l3);
$t11 = $l2 + 8; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l5 = unpack('V', $__astroPHP_M, $t11)[1];
$l6 = $l5;
$t12 = ($l5 !== 1);
if ($t12) { break 7; }
break 5;
} while (false);
$l6 = 1;
$t13 = $l4; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = ((ord($__astroPHP_M[$t13])) === 45);
if ($t14) { break 4; }
$t15 = ($l3 === 1);
if ($t15) { break 6; }
do {
$t16 = $l4 + 1; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$t17 = ((ord($__astroPHP_M[$t16])) !== 45);
if ($t17) { break 1; }
$l6 = 1;
break 5;
} while (false);
$t18 = ($l3 === 2);
if ($t18) { break 6; }
do {
$t19 = $l4 + 2; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$t20 = ((ord($__astroPHP_M[$t19])) !== 45);
if ($t20) { break 1; }
$l6 = 1;
break 5;
} while (false);
$t21 = ($l3 === 3);
if ($t21) { break 6; }
do {
$t22 = $l4 + 3; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$t23 = ((ord($__astroPHP_M[$t22])) !== 45);
if ($t23) { break 1; }
$l6 = 1;
break 5;
} while (false);
$t24 = ($l3 === 4);
if ($t24) { break 6; }
do {
$t25 = $l4 + 4; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$t26 = ((ord($__astroPHP_M[$t25])) !== 45);
if ($t26) { break 1; }
$l6 = 1;
break 5;
} while (false);
$t27 = ($l3 === 5);
if ($t27) { break 6; }
do {
$t28 = $l4 + 5; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$t29 = ((ord($__astroPHP_M[$t28])) !== 45);
if ($t29) { break 1; }
$l6 = 1;
break 5;
} while (false);
$t30 = ($l3 === 6);
if ($t30) { break 6; }
$l6 = 1;
$t31 = $l4 + 6; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$t32 = ((ord($__astroPHP_M[$t31])) === 45);
if ($t32) { break 4; }
break 6;
} while (false);
$l4 = 3;
$t33 = C888::f888($l1, ($l11 & 0xFFFFFFFF), ($l2 + 28) & 0xFFFFFFFF);
$l1 = $t33;
break 9;
} while (false);
$t34 = $l1 + 544; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
C1607::f1607(($l2 + 16) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t34)[1]);
$t35 = $l2 + 16; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$l4 = ord($__astroPHP_M[$t35]);
$t36 = $l2 + 20; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l1 = unpack('V', $__astroPHP_M, $t36)[1];
break 8;
} while (false);
C1881::f1881(0, 0, 1082400);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t37 = ($l6 !== 1);
if ($t37) { break 2; }
} while (false);
do {
$t38 = ($l3 !== 4);
if ($t38) { break 1; }
$t39 = $l4; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = ((unpack('V', $__astroPHP_M, $t39)[1]) === 1936287860);
if ($t40) { break 5; }
} while (false);
$t41 = $l1 + 544; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l6 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = $l6 + 8; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l4 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = $l4 + 16; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l3 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = ($l3 >= 20);
if ($t44) { break 2; }
$l1 = 0;
break 3;
} while (false);
$t45 = $l1 + 544; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l3 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = $l2 + 32; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l5 = unpack('V', $__astroPHP_M, $t46)[1];
$t47 = $l2 + 28; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l7 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = $l2 + 40; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l8 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = C249::f249($l4, $l8);
$l9 = $t49;
do {
do {
$t50 = $l3 + 8; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l6 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = $l6 + 16; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l10 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = ($l10 >= 28);
if ($t52) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l10 = (($l10 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t53 = $l6; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = ($l10 < (unpack('V', $__astroPHP_M, $t53)[1]));
if ($t54) { break 1; }
$t55 = $l6 + 16; $t56 = $l10; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$l1 = $l10;
} while (false);
$l6 = $l1;
$l1 = $l6;
do {
$t57 = $l6;
if ($t57) { break 1; }
$t58 = C1786::f1786($l3, 4, 28);
$l1 = $t58;
} while (false);
$l1 = $l1;
$t59 = ($l1 === 0);
if ($t59) { break 5; }
$t60 = $l1 + 20; $t61 = 4294967295; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
__st64($__astroPHP_M, $t60, $t61);
$t62 = $l1 + 16; $t63 = $l9; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l1 + 12; $t65 = $l8; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l1 + 8; $t67 = $l4; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l1 + 4; $t69 = $l5; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l1; $t71 = $l7; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$l4 = 1;
$l1 = $l1;
break 4;
} while (false);
$l1 = 0;
$l3 = (($l3 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t72 = $l4; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = ($l3 < (unpack('V', $__astroPHP_M, $t72)[1]));
if ($t73) { break 1; }
$t74 = $l4 + 16; $t75 = $l3; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$l1 = $l3;
} while (false);
$l4 = $l1;
$l1 = $l4;
do {
$t76 = $l4;
if ($t76) { break 1; }
$t77 = C1786::f1786($l6, 4, 20);
$l1 = $t77;
} while (false);
$l1 = $l1;
$t78 = ($l1 === 0);
if ($t78) { break 3; }
$t79 = $l2 + 28; if ($t79 < 0 || $t79 + 8 > $__astroPHP_N) __oob($t79);
$l11 = unpack('P', $__astroPHP_M, $t79)[1];
$t80 = $l2 + 36; if ($t80 < 0 || $t80 + 8 > $__astroPHP_N) __oob($t80);
$l12 = unpack('P', $__astroPHP_M, $t80)[1];
$t81 = $l2 + 44; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$t82 = $l1 + 16; $t83 = unpack('V', $__astroPHP_M, $t81)[1]; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255); $__astroPHP_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroPHP_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroPHP_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l1 + 8; $t85 = $l12; if ($t84 < 0 || $t84 + 8 > $__astroPHP_N) __oob($t84);
__st64($__astroPHP_M, $t84, $t85);
$t86 = $l1; $t87 = $l11; if ($t86 < 0 || $t86 + 8 > $__astroPHP_N) __oob($t86);
__st64($__astroPHP_M, $t86, $t87);
$l4 = 0;
$l1 = $l1;
break 2;
} while (false);
do {
do {
$t88 = $l1 + 544; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$l5 = unpack('V', $__astroPHP_M, $t88)[1];
$t89 = $l5 + 8; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$l4 = unpack('V', $__astroPHP_M, $t89)[1];
$t90 = $l4 + 16; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$l3 = unpack('V', $__astroPHP_M, $t90)[1];
$t91 = ($l3 >= 12);
if ($t91) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l3 = (($l3 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t92 = $l4; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$t93 = ($l3 < (unpack('V', $__astroPHP_M, $t92)[1]));
if ($t93) { break 1; }
$t94 = $l4 + 16; $t95 = $l3; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$l1 = $l3;
} while (false);
$t96 = $l2 + 32; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$l3 = unpack('V', $__astroPHP_M, $t96)[1];
$t97 = $l2 + 28; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$l6 = unpack('V', $__astroPHP_M, $t97)[1];
$l4 = $l1;
$l1 = $l4;
do {
$t98 = $l4;
if ($t98) { break 1; }
$t99 = C1786::f1786($l5, 4, 12);
$l1 = $t99;
} while (false);
$l1 = $l1;
$t100 = ($l1 === 0);
if ($t100) { break 2; }
$t101 = $l1 + 8; $t102 = 4294967295; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255); $__astroPHP_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroPHP_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroPHP_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l1 + 4; $t104 = $l3; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$__astroPHP_M[$t103] = chr($t104 & 255); $__astroPHP_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroPHP_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroPHP_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = $l1; $t106 = $l6; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$__astroPHP_M[$t105] = chr($t106 & 255); $__astroPHP_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroPHP_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroPHP_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$l4 = 4;
$l1 = $l1;
} while (false);
$t107 = $l0; $t108 = $l4; if ($t107 < 0 || $t107 + 1 > $__astroPHP_N) __oob($t107);
$__astroPHP_M[$t107] = chr($t108 & 255);
$t109 = $l0 + 4; $t110 = $l1; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$__astroPHP_M[$t109] = chr($t110 & 255); $__astroPHP_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroPHP_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroPHP_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
