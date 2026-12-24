<?php
namespace AstroPHP\Internal\Generated;
final class C1033 {
public static function f1033($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$l5 = ($l4 + (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l1 = ($l4 + 8) & 0xFFFFFFFF;
$l4 = $l4;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l1;
$l1 = $l4;
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l7 = unpack('V', $__astroPHP_M, $t3)[1];
do {
do {
do {
do {
do {
do {
$t4 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ord($__astroPHP_M[$t4]);
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } elseif ($t5 === 2) { break 3; } elseif ($t5 === 3) { break 4; } elseif ($t5 === 4) { break 5; } else { break 1; }
} while (false);
do {
$t6 = $l7; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l1 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = ($l1 === 0);
if ($t7) { break 1; }
do {
$t8 = $l0 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t8)[1])) & 0xFFFFFFFF;
$t9 = $l0 + 12; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = ($l1 < (unpack('V', $__astroPHP_M, $t9)[1]));
if ($t10) { break 1; }
C1028::f1028($l0, $l7);
break 2;
} while (false);
$t11 = $l0 + 16; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = $l7; $t13 = ((unpack('V', $__astroPHP_M, $t11)[1]) + $l1) & 0xFFFFFFFF; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
} while (false);
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ($l7 + 8) & 0xFFFFFFFF);
do {
$t14 = $l2 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l1 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = ($l1 === 0);
if ($t15) { break 1; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t16 = $l2 + 8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l4 = unpack('V', $__astroPHP_M, $t16)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
C1036::f1036($l0, $l4);
$l3 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l1 = $l3;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$t17 = $l3;
if ($t17) { continue 1; }
break;
}
} while (false);
$t18 = $l7 + 4; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l1 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = ($l1 === 0);
if ($t19) { break 5; }
do {
$t20 = $l0 + 8; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t20)[1])) & 0xFFFFFFFF;
$t21 = $l0 + 12; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = ($l1 < (unpack('V', $__astroPHP_M, $t21)[1]));
if ($t22) { break 1; }
C1028::f1028($l0, ($l7 + 4) & 0xFFFFFFFF);
break 6;
} while (false);
$t23 = $l0 + 16; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = $l7 + 4; $t25 = ((unpack('V', $__astroPHP_M, $t23)[1]) + $l1) & 0xFFFFFFFF; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
break 5;
} while (false);
do {
$t26 = $l7; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l1 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = ($l1 === 0);
if ($t27) { break 1; }
do {
$t28 = $l0 + 8; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t28)[1])) & 0xFFFFFFFF;
$t29 = $l0 + 12; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = ($l1 < (unpack('V', $__astroPHP_M, $t29)[1]));
if ($t30) { break 1; }
C1028::f1028($l0, $l7);
break 2;
} while (false);
$t31 = $l0 + 16; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l7; $t33 = ((unpack('V', $__astroPHP_M, $t31)[1]) + $l1) & 0xFFFFFFFF; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
} while (false);
C1090::f1090($l0, $l7);
$t34 = $l7 + 4; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l1 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = ($l1 === 0);
if ($t35) { break 4; }
do {
$t36 = $l0 + 8; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t36)[1])) & 0xFFFFFFFF;
$t37 = $l0 + 12; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = ($l1 < (unpack('V', $__astroPHP_M, $t37)[1]));
if ($t38) { break 1; }
C1028::f1028($l0, ($l7 + 4) & 0xFFFFFFFF);
break 5;
} while (false);
$t39 = $l0 + 16; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = $l7 + 4; $t41 = ((unpack('V', $__astroPHP_M, $t39)[1]) + $l1) & 0xFFFFFFFF; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
break 4;
} while (false);
do {
$t42 = $l7; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l1 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = ($l1 === 0);
if ($t43) { break 1; }
do {
$t44 = $l0 + 8; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t44)[1])) & 0xFFFFFFFF;
$t45 = $l0 + 12; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = ($l1 < (unpack('V', $__astroPHP_M, $t45)[1]));
if ($t46) { break 1; }
C1028::f1028($l0, $l7);
break 2;
} while (false);
$t47 = $l0 + 16; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = $l7; $t49 = ((unpack('V', $__astroPHP_M, $t47)[1]) + $l1) & 0xFFFFFFFF; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
} while (false);
C1091::f1091($l0, $l7);
$t50 = $l7 + 4; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l1 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = ($l1 === 0);
if ($t51) { break 3; }
do {
$t52 = $l0 + 8; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t52)[1])) & 0xFFFFFFFF;
$t53 = $l0 + 12; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = ($l1 < (unpack('V', $__astroPHP_M, $t53)[1]));
if ($t54) { break 1; }
C1028::f1028($l0, ($l7 + 4) & 0xFFFFFFFF);
break 4;
} while (false);
$t55 = $l0 + 16; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$t56 = $l7 + 4; $t57 = ((unpack('V', $__astroPHP_M, $t55)[1]) + $l1) & 0xFFFFFFFF; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
break 3;
} while (false);
do {
$t58 = $l7; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l1 = unpack('V', $__astroPHP_M, $t58)[1];
$t59 = ($l1 === 0);
if ($t59) { break 1; }
do {
$t60 = $l0 + 8; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t60)[1])) & 0xFFFFFFFF;
$t61 = $l0 + 12; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = ($l1 < (unpack('V', $__astroPHP_M, $t61)[1]));
if ($t62) { break 1; }
C1028::f1028($l0, $l7);
break 2;
} while (false);
$t63 = $l0 + 16; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$t64 = $l7; $t65 = ((unpack('V', $__astroPHP_M, $t63)[1]) + $l1) & 0xFFFFFFFF; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
} while (false);
C1091::f1091($l0, $l7);
$t66 = $l7 + 4; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l1 = unpack('V', $__astroPHP_M, $t66)[1];
$t67 = ($l1 === 0);
if ($t67) { break 2; }
do {
$t68 = $l0 + 8; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t68)[1])) & 0xFFFFFFFF;
$t69 = $l0 + 12; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$t70 = ($l1 < (unpack('V', $__astroPHP_M, $t69)[1]));
if ($t70) { break 1; }
C1028::f1028($l0, ($l7 + 4) & 0xFFFFFFFF);
break 3;
} while (false);
$t71 = $l0 + 16; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = $l7 + 4; $t73 = ((unpack('V', $__astroPHP_M, $t71)[1]) + $l1) & 0xFFFFFFFF; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
break 2;
} while (false);
do {
$t74 = $l7; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l1 = unpack('V', $__astroPHP_M, $t74)[1];
$t75 = ($l1 === 0);
if ($t75) { break 1; }
do {
$t76 = $l0 + 8; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t76)[1])) & 0xFFFFFFFF;
$t77 = $l0 + 12; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$t78 = ($l1 < (unpack('V', $__astroPHP_M, $t77)[1]));
if ($t78) { break 1; }
C1028::f1028($l0, $l7);
break 2;
} while (false);
$t79 = $l0 + 16; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$t80 = $l7; $t81 = ((unpack('V', $__astroPHP_M, $t79)[1]) + $l1) & 0xFFFFFFFF; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
} while (false);
C1086::f1086($l0, $l7);
$t82 = $l7 + 4; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l1 = unpack('V', $__astroPHP_M, $t82)[1];
$t83 = ($l1 === 0);
if ($t83) { break 1; }
do {
$t84 = $l0 + 8; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t84)[1])) & 0xFFFFFFFF;
$t85 = $l0 + 12; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$t86 = ($l1 < (unpack('V', $__astroPHP_M, $t85)[1]));
if ($t86) { break 1; }
C1028::f1028($l0, ($l7 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t87 = $l0 + 16; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$t88 = $l7 + 4; $t89 = ((unpack('V', $__astroPHP_M, $t87)[1]) + $l1) & 0xFFFFFFFF; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
} while (false);
$l1 = ($l6 + ((($l6 === $l5)) ? 0 : 8)) & 0xFFFFFFFF;
$l4 = $l6;
$t90 = ($l6 !== $l5);
if ($t90) { continue 1; }
break;
}
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
