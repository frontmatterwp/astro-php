<?php
namespace AstroPHP\Internal\Generated;
final class C1077 {
public static function f1077($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) !== 1);
if ($t1) { break 1; }
do {
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l3 === 0);
if ($t3) { break 1; }
do {
$t4 = $l0 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t4)[1])) & 0xFFFFFFFF;
$t5 = $l0 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = ($l3 < (unpack('V', $__astroPHP_M, $t5)[1]));
if ($t6) { break 1; }
C1028::f1028($l0, ($l1 + 12) & 0xFFFFFFFF);
break 2;
} while (false);
$t7 = $l0 + 16; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l1 + 12; $t9 = ((unpack('V', $__astroPHP_M, $t7)[1]) + $l3) & 0xFFFFFFFF; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
} while (false);
$t10 = $l1 + 16; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l3 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = ($l3 === 0);
if ($t11) { break 2; }
do {
$t12 = $l0 + 8; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t12)[1])) & 0xFFFFFFFF;
$t13 = $l0 + 12; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = ($l3 < (unpack('V', $__astroPHP_M, $t13)[1]));
if ($t14) { break 1; }
C1028::f1028($l0, ($l1 + 16) & 0xFFFFFFFF);
break 3;
} while (false);
$t15 = $l0 + 16; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l1 + 16; $t17 = ((unpack('V', $__astroPHP_M, $t15)[1]) + $l3) & 0xFFFFFFFF; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
break 2;
} while (false);
do {
$t18 = $l1 + 12; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l3 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = ($l3 === 0);
if ($t19) { break 1; }
do {
$t20 = $l0 + 8; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t20)[1])) & 0xFFFFFFFF;
$t21 = $l0 + 12; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = ($l3 < (unpack('V', $__astroPHP_M, $t21)[1]));
if ($t22) { break 1; }
C1028::f1028($l0, ($l1 + 12) & 0xFFFFFFFF);
break 2;
} while (false);
$t23 = $l0 + 16; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = $l1 + 12; $t25 = ((unpack('V', $__astroPHP_M, $t23)[1]) + $l3) & 0xFFFFFFFF; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
} while (false);
$t26 = $l1 + 16; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l3 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = ($l3 === 0);
if ($t27) { break 1; }
do {
$t28 = $l0 + 8; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t28)[1])) & 0xFFFFFFFF;
$t29 = $l0 + 12; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = ($l3 < (unpack('V', $__astroPHP_M, $t29)[1]));
if ($t30) { break 1; }
C1028::f1028($l0, ($l1 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
$t31 = $l0 + 16; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l1 + 16; $t33 = ((unpack('V', $__astroPHP_M, $t31)[1]) + $l3) & 0xFFFFFFFF; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
} while (false);
do {
$t34 = $l1 + 44; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$l3 = ord($__astroPHP_M[$t34]);
$t35 = ($l3 === 2);
if ($t35) { break 1; }
$t36 = C1580::f1580(($l1 + 44) & 0xFFFFFFFF);
$t37 = $l1 + 48; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l4 = unpack('V', $__astroPHP_M, $t37)[1];
do {
$t38 = (($l3 & 1) === 0);
if ($t38) { break 1; }
do {
$t39 = $l4; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l1 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = ($l1 === 0);
if ($t40) { break 1; }
do {
$t41 = $l0 + 8; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t41)[1])) & 0xFFFFFFFF;
$t42 = $l0 + 12; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = ($l1 < (unpack('V', $__astroPHP_M, $t42)[1]));
if ($t43) { break 1; }
C1028::f1028($l0, $l4);
break 2;
} while (false);
$t44 = $l0 + 16; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = $l4; $t46 = ((unpack('V', $__astroPHP_M, $t44)[1]) + $l1) & 0xFFFFFFFF; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
} while (false);
do {
$t47 = $l4 + 12; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l1 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = ($l1 === 0);
if ($t48) { break 1; }
$l1 = __mul32($l1, 52);
$t49 = $l4 + 8; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l3 = unpack('V', $__astroPHP_M, $t49)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C1035::f1035($l0, $l3);
$l5 = ($l1 + 4294967244) & 0xFFFFFFFF;
$l1 = $l5;
$l3 = ($l3 + 52) & 0xFFFFFFFF;
$t50 = $l5;
if ($t50) { continue 1; }
break;
}
} while (false);
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
do {
$t51 = $l2 + 12; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l1 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = ($l1 === 0);
if ($t52) { break 1; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t53 = $l2 + 8; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l3 = unpack('V', $__astroPHP_M, $t53)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C1036::f1036($l0, $l3);
$l5 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l1 = $l5;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t54 = $l5;
if ($t54) { continue 1; }
break;
}
} while (false);
$t55 = $l4 + 4; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l1 = unpack('V', $__astroPHP_M, $t55)[1];
$t56 = ($l1 === 0);
if ($t56) { break 2; }
do {
$t57 = $l0 + 8; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t57)[1])) & 0xFFFFFFFF;
$t58 = $l0 + 12; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$t59 = ($l1 < (unpack('V', $__astroPHP_M, $t58)[1]));
if ($t59) { break 1; }
C1028::f1028($l0, ($l4 + 4) & 0xFFFFFFFF);
break 3;
} while (false);
$t60 = $l0 + 16; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = $l4 + 4; $t62 = ((unpack('V', $__astroPHP_M, $t60)[1]) + $l1) & 0xFFFFFFFF; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
break 2;
} while (false);
do {
$t63 = $l4; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l1 = unpack('V', $__astroPHP_M, $t63)[1];
$t64 = ($l1 === 0);
if ($t64) { break 1; }
do {
$t65 = $l0 + 8; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t65)[1])) & 0xFFFFFFFF;
$t66 = $l0 + 12; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$t67 = ($l1 < (unpack('V', $__astroPHP_M, $t66)[1]));
if ($t67) { break 1; }
C1028::f1028($l0, $l4);
break 2;
} while (false);
$t68 = $l0 + 16; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$t69 = $l4; $t70 = ((unpack('V', $__astroPHP_M, $t68)[1]) + $l1) & 0xFFFFFFFF; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
} while (false);
C1077::f1077($l0, $l4);
$t71 = $l4 + 4; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l1 = unpack('V', $__astroPHP_M, $t71)[1];
$t72 = ($l1 === 0);
if ($t72) { break 1; }
do {
$t73 = $l0 + 8; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t73)[1])) & 0xFFFFFFFF;
$t74 = $l0 + 12; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$t75 = ($l1 < (unpack('V', $__astroPHP_M, $t74)[1]));
if ($t75) { break 1; }
C1028::f1028($l0, ($l4 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t76 = $l0 + 16; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$t77 = $l4 + 4; $t78 = ((unpack('V', $__astroPHP_M, $t76)[1]) + $l1) & 0xFFFFFFFF; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255); $__astroPHP_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroPHP_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroPHP_M[$t77 + 3] = chr(($t78 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
