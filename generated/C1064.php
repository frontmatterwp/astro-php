<?php
namespace AstroPHP\Internal\Generated;
final class C1064 {
public static function f1064($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = C1573::f1573($l1);
do {
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l3 === 0);
if ($t2) { break 1; }
do {
$t3 = $l3; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l4 === 0);
if ($t4) { break 1; }
do {
$t5 = $l0 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t5)[1])) & 0xFFFFFFFF;
$t6 = $l0 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ($l4 < (unpack('V', $__astroPHP_M, $t6)[1]));
if ($t7) { break 1; }
C1028::f1028($l0, $l3);
break 2;
} while (false);
$t8 = $l0 + 16; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l3; $t10 = ((unpack('V', $__astroPHP_M, $t8)[1]) + $l4) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
} while (false);
C1030::f1030($l0, ($l3 + 8) & 0xFFFFFFFF);
$t11 = $l3 + 4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l4 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = ($l4 === 0);
if ($t12) { break 1; }
do {
$t13 = $l0 + 8; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t13)[1])) & 0xFFFFFFFF;
$t14 = $l0 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ($l4 < (unpack('V', $__astroPHP_M, $t14)[1]));
if ($t15) { break 1; }
C1028::f1028($l0, ($l3 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t16 = $l0 + 16; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l3 + 4; $t18 = ((unpack('V', $__astroPHP_M, $t16)[1]) + $l4) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
do {
$t19 = $l1 + 12; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l5 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l5 + 12; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l3 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = ($l3 === 0);
if ($t21) { break 1; }
$l3 = __mul32($l3, 48);
$t22 = $l5 + 8; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l4 = unpack('V', $__astroPHP_M, $t22)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
C1048::f1048($l0, $l4);
$l6 = ($l3 + 4294967248) & 0xFFFFFFFF;
$l3 = $l6;
$l4 = ($l4 + 48) & 0xFFFFFFFF;
$t23 = $l6;
if ($t23) { continue 1; }
break;
}
} while (false);
do {
$t24 = $l5 + 24; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l7 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = ($l7 === 0);
if ($t25) { break 1; }
do {
$t26 = $l7 + 12; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l3 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = ($l3 === 0);
if ($t27) { break 1; }
$l5 = __mul32($l3, 20);
$t28 = $l7 + 8; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l8 = unpack('V', $__astroPHP_M, $t28)[1];
$l3 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l4 = $l3;
$l3 = ($l8 + $l4) & 0xFFFFFFFF;
$t29 = $l3; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l6 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = ($l6 === 0);
if ($t30) { break 1; }
do {
$t31 = $l0 + 8; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l6 = ($l6 - (unpack('V', $__astroPHP_M, $t31)[1])) & 0xFFFFFFFF;
$t32 = $l0 + 12; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = ($l6 < (unpack('V', $__astroPHP_M, $t32)[1]));
if ($t33) { break 1; }
C1028::f1028($l0, $l3);
break 2;
} while (false);
$t34 = $l0 + 16; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = $l3; $t36 = ((unpack('V', $__astroPHP_M, $t34)[1]) + $l6) & 0xFFFFFFFF; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
} while (false);
C1029::f1029($l0, ($l3 + 8) & 0xFFFFFFFF);
do {
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$t37 = $l3; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l6 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = ($l6 === 0);
if ($t38) { break 1; }
do {
$t39 = $l0 + 8; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l6 = ($l6 - (unpack('V', $__astroPHP_M, $t39)[1])) & 0xFFFFFFFF;
$t40 = $l0 + 12; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = ($l6 < (unpack('V', $__astroPHP_M, $t40)[1]));
if ($t41) { break 1; }
C1028::f1028($l0, $l3);
break 2;
} while (false);
$t42 = $l0 + 16; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = $l3; $t44 = ((unpack('V', $__astroPHP_M, $t42)[1]) + $l6) & 0xFFFFFFFF; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
} while (false);
$l4 = ($l4 + 20) & 0xFFFFFFFF;
$l3 = $l4;
$t45 = ($l5 !== $l4);
if ($t45) { continue 1; }
break;
}
} while (false);
C1049::f1049($l0, ($l7 + 24) & 0xFFFFFFFF);
$t46 = $l7 + 44; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l3 = unpack('V', $__astroPHP_M, $t46)[1];
$t47 = ($l3 === 0);
if ($t47) { break 1; }
do {
$t48 = $l3; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l4 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = ($l4 === 0);
if ($t49) { break 1; }
do {
$t50 = $l0 + 8; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t50)[1])) & 0xFFFFFFFF;
$t51 = $l0 + 12; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = ($l4 < (unpack('V', $__astroPHP_M, $t51)[1]));
if ($t52) { break 1; }
C1028::f1028($l0, $l3);
break 2;
} while (false);
$t53 = $l0 + 16; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l3; $t55 = ((unpack('V', $__astroPHP_M, $t53)[1]) + $l4) & 0xFFFFFFFF; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
} while (false);
C1031::f1031($l0, ($l3 + 8) & 0xFFFFFFFF);
$t56 = $l3 + 4; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l4 = unpack('V', $__astroPHP_M, $t56)[1];
$t57 = ($l4 === 0);
if ($t57) { break 1; }
do {
$t58 = $l0 + 8; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t58)[1])) & 0xFFFFFFFF;
$t59 = $l0 + 12; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$t60 = ($l4 < (unpack('V', $__astroPHP_M, $t59)[1]));
if ($t60) { break 1; }
C1028::f1028($l0, ($l3 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t61 = $l0 + 16; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = $l3 + 4; $t63 = ((unpack('V', $__astroPHP_M, $t61)[1]) + $l4) & 0xFFFFFFFF; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
} while (false);
do {
$t64 = $l1 + 16; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l3 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = ($l3 === 0);
if ($t65) { break 1; }
do {
$t66 = $l3; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l4 = unpack('V', $__astroPHP_M, $t66)[1];
$t67 = ($l4 === 0);
if ($t67) { break 1; }
do {
$t68 = $l0 + 8; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t68)[1])) & 0xFFFFFFFF;
$t69 = $l0 + 12; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$t70 = ($l4 < (unpack('V', $__astroPHP_M, $t69)[1]));
if ($t70) { break 1; }
C1028::f1028($l0, $l3);
break 2;
} while (false);
$t71 = $l0 + 16; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = $l3; $t73 = ((unpack('V', $__astroPHP_M, $t71)[1]) + $l4) & 0xFFFFFFFF; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
} while (false);
C1031::f1031($l0, ($l3 + 8) & 0xFFFFFFFF);
$t74 = $l3 + 4; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l4 = unpack('V', $__astroPHP_M, $t74)[1];
$t75 = ($l4 === 0);
if ($t75) { break 1; }
do {
$t76 = $l0 + 8; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t76)[1])) & 0xFFFFFFFF;
$t77 = $l0 + 12; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$t78 = ($l4 < (unpack('V', $__astroPHP_M, $t77)[1]));
if ($t78) { break 1; }
C1028::f1028($l0, ($l3 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t79 = $l0 + 16; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$t80 = $l3 + 4; $t81 = ((unpack('V', $__astroPHP_M, $t79)[1]) + $l4) & 0xFFFFFFFF; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
} while (false);
do {
$t82 = $l1 + 20; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l5 = unpack('V', $__astroPHP_M, $t82)[1];
$t83 = $l5; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l3 = unpack('V', $__astroPHP_M, $t83)[1];
$t84 = ($l3 === 0);
if ($t84) { break 1; }
do {
$t85 = $l0 + 8; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t85)[1])) & 0xFFFFFFFF;
$t86 = $l0 + 12; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$t87 = ($l3 < (unpack('V', $__astroPHP_M, $t86)[1]));
if ($t87) { break 1; }
C1028::f1028($l0, $l5);
break 2;
} while (false);
$t88 = $l0 + 16; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$t89 = $l5; $t90 = ((unpack('V', $__astroPHP_M, $t88)[1]) + $l3) & 0xFFFFFFFF; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
} while (false);
do {
$t91 = $l5 + 12; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$l3 = unpack('V', $__astroPHP_M, $t91)[1];
$t92 = ($l3 === 0);
if ($t92) { break 1; }
$l3 = __mul32($l3, 52);
$t93 = $l5 + 8; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$l4 = unpack('V', $__astroPHP_M, $t93)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
C1035::f1035($l0, $l4);
$l6 = ($l3 + 4294967244) & 0xFFFFFFFF;
$l3 = $l6;
$l4 = ($l4 + 52) & 0xFFFFFFFF;
$t94 = $l6;
if ($t94) { continue 1; }
break;
}
} while (false);
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF);
do {
$t95 = $l2 + 12; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$l3 = unpack('V', $__astroPHP_M, $t95)[1];
$t96 = ($l3 === 0);
if ($t96) { break 1; }
$l3 = ($l3 << (3 & 31)) & 0xFFFFFFFF;
$t97 = $l2 + 8; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$l4 = unpack('V', $__astroPHP_M, $t97)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
C1036::f1036($l0, $l4);
$l6 = ($l3 + 4294967288) & 0xFFFFFFFF;
$l3 = $l6;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$t98 = $l6;
if ($t98) { continue 1; }
break;
}
} while (false);
do {
$t99 = $l5 + 4; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$l3 = unpack('V', $__astroPHP_M, $t99)[1];
$t100 = ($l3 === 0);
if ($t100) { break 1; }
do {
$t101 = $l0 + 8; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t101)[1])) & 0xFFFFFFFF;
$t102 = $l0 + 12; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$t103 = ($l3 < (unpack('V', $__astroPHP_M, $t102)[1]));
if ($t103) { break 1; }
C1028::f1028($l0, ($l5 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t104 = $l0 + 16; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$t105 = $l5 + 4; $t106 = ((unpack('V', $__astroPHP_M, $t104)[1]) + $l3) & 0xFFFFFFFF; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$__astroPHP_M[$t105] = chr($t106 & 255); $__astroPHP_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroPHP_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroPHP_M[$t105 + 3] = chr(($t106 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
