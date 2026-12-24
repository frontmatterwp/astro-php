<?php
namespace AstroPHP\Internal\Generated;
final class C1230 {
public static function f1230($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 5; } elseif ($t1 === 5) { break 6; } elseif ($t1 === 6) { break 7; } elseif ($t1 === 7) { break 8; } else { break 1; }
} while (false);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
C1449::f1449(unpack('V', $__astroPHP_M, $t2)[1], $l1);
break 8;
} while (false);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l0 = unpack('V', $__astroPHP_M, $t3)[1];
do {
do {
$t4 = $l1 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l3 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l1; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = ($l3 !== (unpack('V', $__astroPHP_M, $t5)[1]));
if ($t6) { break 1; }
C1804::f1804($l1, 123);
break 2;
} while (false);
$t7 = $l1 + 8; $t8 = ($l3 + 1) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l1 + 4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = (((unpack('V', $__astroPHP_M, $t9)[1]) + $l3) & 0xFFFFFFFF); $t11 = 123; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255);
} while (false);
$t12 = $l2 + 4; $t13 = 0; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255);
$t14 = $l2; $t15 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
C1146::f1146($l2, 1110986, 4, 1113660);
$t16 = $l2 + 8; $t17 = $l0; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
C1430::f1430($l2, 1113668, 14, ($l2 + 8) & 0xFFFFFFFF);
C1431::f1431($l2, 1113682, 8, ($l0 + 12) & 0xFFFFFFFF);
C1432::f1432($l2, 1113690, 14, ($l0 + 28) & 0xFFFFFFFF);
$t18 = $l0; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l2 + 8; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
C1143::f1143($l2, 1116211, 5, ($l2 + 8) & 0xFFFFFFFF);
C1143::f1143($l2, 1116216, 3, ((($l2 + 8) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF);
do {
$t21 = $l2; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = (unpack('V', $__astroPHP_M, $t21)[1]) + 52; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$t23 = ((ord($__astroPHP_M[$t22])) !== 1);
if ($t23) { break 1; }
C1144::f1144($l2, 1116219, 5, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t24 = $l2; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l1 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l1 + 8; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l0 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = $l1; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = ($l0 !== (unpack('V', $__astroPHP_M, $t26)[1]));
if ($t27) { break 1; }
C1804::f1804($l1, 125);
break 8;
} while (false);
$t28 = $l1 + 8; $t29 = ($l0 + 1) & 0xFFFFFFFF; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1 + 4; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = (((unpack('V', $__astroPHP_M, $t30)[1]) + $l0) & 0xFFFFFFFF); $t32 = 125; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255);
break 7;
} while (false);
$t33 = $l0 + 4; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l0 = unpack('V', $__astroPHP_M, $t33)[1];
do {
do {
$t34 = $l1 + 8; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l3 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l1; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = ($l3 !== (unpack('V', $__astroPHP_M, $t35)[1]));
if ($t36) { break 1; }
C1804::f1804($l1, 123);
break 2;
} while (false);
$t37 = $l1 + 8; $t38 = ($l3 + 1) & 0xFFFFFFFF; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l1 + 4; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = (((unpack('V', $__astroPHP_M, $t39)[1]) + $l3) & 0xFFFFFFFF); $t41 = 123; if ($t40 < 0 || $t40 + 1 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255);
} while (false);
$t42 = $l2 + 4; $t43 = 0; if ($t42 < 0 || $t42 + 1 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255);
$t44 = $l2; $t45 = $l1; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
C1146::f1146($l2, 1110986, 4, 1113744);
C1433::f1433($l2, 1113752, 15, ($l0 + 8) & 0xFFFFFFFF);
C1431::f1431($l2, 1113682, 8, ($l0 + 20) & 0xFFFFFFFF);
C1434::f1434($l2, 1113767, 15, ($l0 + 36) & 0xFFFFFFFF);
$t46 = $l0; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
$t47 = $l2 + 8; $t48 = unpack('P', $__astroPHP_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
__st64($__astroPHP_M, $t47, $t48);
C1143::f1143($l2, 1116211, 5, ($l2 + 8) & 0xFFFFFFFF);
C1143::f1143($l2, 1116216, 3, ((($l2 + 8) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF);
do {
$t49 = $l2; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$t50 = (unpack('V', $__astroPHP_M, $t49)[1]) + 52; if ($t50 < 0 || $t50 + 1 > $__astroPHP_N) __oob($t50);
$t51 = ((ord($__astroPHP_M[$t50])) !== 1);
if ($t51) { break 1; }
C1144::f1144($l2, 1116219, 5, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t52 = $l2; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l1 = unpack('V', $__astroPHP_M, $t52)[1];
$t53 = $l1 + 8; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l0 = unpack('V', $__astroPHP_M, $t53)[1];
$t54 = $l1; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = ($l0 !== (unpack('V', $__astroPHP_M, $t54)[1]));
if ($t55) { break 1; }
C1804::f1804($l1, 125);
break 7;
} while (false);
$t56 = $l1 + 8; $t57 = ($l0 + 1) & 0xFFFFFFFF; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l1 + 4; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$t59 = (((unpack('V', $__astroPHP_M, $t58)[1]) + $l0) & 0xFFFFFFFF); $t60 = 125; if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255);
break 6;
} while (false);
$t61 = $l0 + 4; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l0 = unpack('V', $__astroPHP_M, $t61)[1];
do {
do {
$t62 = $l1 + 8; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l3 = unpack('V', $__astroPHP_M, $t62)[1];
$t63 = $l1; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$t64 = ($l3 !== (unpack('V', $__astroPHP_M, $t63)[1]));
if ($t64) { break 1; }
C1804::f1804($l1, 123);
break 2;
} while (false);
$t65 = $l1 + 8; $t66 = ($l3 + 1) & 0xFFFFFFFF; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l1 + 4; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$t68 = (((unpack('V', $__astroPHP_M, $t67)[1]) + $l3) & 0xFFFFFFFF); $t69 = 123; if ($t68 < 0 || $t68 + 1 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255);
} while (false);
$t70 = $l2 + 4; $t71 = 0; if ($t70 < 0 || $t70 + 1 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255);
$t72 = $l2; $t73 = $l1; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
C1146::f1146($l2, 1110986, 4, 1113932);
C1443::f1443($l2, 1112704, 10, ($l0 + 8) & 0xFFFFFFFF);
$t74 = $l0; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
$t75 = $l2 + 8; $t76 = unpack('P', $__astroPHP_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroPHP_N) __oob($t75);
__st64($__astroPHP_M, $t75, $t76);
C1143::f1143($l2, 1116211, 5, ($l2 + 8) & 0xFFFFFFFF);
C1143::f1143($l2, 1116216, 3, ((($l2 + 8) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF);
do {
$t77 = $l2; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$t78 = (unpack('V', $__astroPHP_M, $t77)[1]) + 52; if ($t78 < 0 || $t78 + 1 > $__astroPHP_N) __oob($t78);
$t79 = ((ord($__astroPHP_M[$t78])) !== 1);
if ($t79) { break 1; }
C1144::f1144($l2, 1116219, 5, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t80 = $l2; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l1 = unpack('V', $__astroPHP_M, $t80)[1];
$t81 = $l1 + 8; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l0 = unpack('V', $__astroPHP_M, $t81)[1];
$t82 = $l1; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$t83 = ($l0 !== (unpack('V', $__astroPHP_M, $t82)[1]));
if ($t83) { break 1; }
C1804::f1804($l1, 125);
break 6;
} while (false);
$t84 = $l1 + 8; $t85 = ($l0 + 1) & 0xFFFFFFFF; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255); $__astroPHP_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroPHP_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroPHP_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l1 + 4; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$t87 = (((unpack('V', $__astroPHP_M, $t86)[1]) + $l0) & 0xFFFFFFFF); $t88 = 125; if ($t87 < 0 || $t87 + 1 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255);
break 5;
} while (false);
$t89 = $l0 + 4; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
C1450::f1450(unpack('V', $__astroPHP_M, $t89)[1], $l1);
break 4;
} while (false);
$t90 = $l0 + 4; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
C1451::f1451(unpack('V', $__astroPHP_M, $t90)[1], $l1);
break 3;
} while (false);
$t91 = $l0 + 4; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
C1452::f1452(unpack('V', $__astroPHP_M, $t91)[1], $l1);
break 2;
} while (false);
$t92 = $l0 + 4; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
C1453::f1453(unpack('V', $__astroPHP_M, $t92)[1], $l1);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
