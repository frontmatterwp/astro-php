<?php
namespace AstroPHP\Internal\Generated;
final class C1048 {
public static function f1048($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l2 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__astroPHP_M, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
do {
$t8 = $l1 + 12; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l2 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l3 = __mul32($l2, 20);
$t10 = $l1 + 8; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l4 = unpack('V', $__astroPHP_M, $t10)[1];
$l2 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l5 = $l2;
$l2 = ($l4 + $l5) & 0xFFFFFFFF;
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
C1029::f1029($l0, ($l2 + 8) & 0xFFFFFFFF);
do {
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$t19 = $l2; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l6 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = ($l6 === 0);
if ($t20) { break 1; }
do {
$t21 = $l0 + 8; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l6 = ($l6 - (unpack('V', $__astroPHP_M, $t21)[1])) & 0xFFFFFFFF;
$t22 = $l0 + 12; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = ($l6 < (unpack('V', $__astroPHP_M, $t22)[1]));
if ($t23) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t24 = $l0 + 16; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = $l2; $t26 = ((unpack('V', $__astroPHP_M, $t24)[1]) + $l6) & 0xFFFFFFFF; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
} while (false);
$l5 = ($l5 + 20) & 0xFFFFFFFF;
$l2 = $l5;
$t27 = ($l3 !== $l5);
if ($t27) { continue 1; }
break;
}
} while (false);
$t28 = $l1 + 28; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l2 = unpack('V', $__astroPHP_M, $t28)[1];
do {
do {
do {
do {
do {
$t29 = $l1 + 24; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$t30 = ord($__astroPHP_M[$t29]);
if ($t30 === 0) { break 1; } elseif ($t30 === 1) { break 2; } elseif ($t30 === 2) { break 3; } elseif ($t30 === 3) { break 4; } else { break 1; }
} while (false);
do {
$t31 = $l2; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l5 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = ($l5 === 0);
if ($t32) { break 1; }
do {
$t33 = $l0 + 8; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l5 = ($l5 - (unpack('V', $__astroPHP_M, $t33)[1])) & 0xFFFFFFFF;
$t34 = $l0 + 12; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = ($l5 < (unpack('V', $__astroPHP_M, $t34)[1]));
if ($t35) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t36 = $l0 + 16; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = $l2; $t38 = ((unpack('V', $__astroPHP_M, $t36)[1]) + $l5) & 0xFFFFFFFF; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
} while (false);
$t39 = $l2 + 4; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l5 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = ($l5 === 0);
if ($t40) { break 4; }
do {
$t41 = $l0 + 8; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l5 = ($l5 - (unpack('V', $__astroPHP_M, $t41)[1])) & 0xFFFFFFFF;
$t42 = $l0 + 12; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = ($l5 < (unpack('V', $__astroPHP_M, $t42)[1]));
if ($t43) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
break 5;
} while (false);
$t44 = $l0 + 16; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = $l2 + 4; $t46 = ((unpack('V', $__astroPHP_M, $t44)[1]) + $l5) & 0xFFFFFFFF; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
break 4;
} while (false);
C1084::f1084($l0, $l2);
break 3;
} while (false);
do {
$t47 = $l2; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l5 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = ($l5 === 0);
if ($t48) { break 1; }
do {
$t49 = $l0 + 8; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l5 = ($l5 - (unpack('V', $__astroPHP_M, $t49)[1])) & 0xFFFFFFFF;
$t50 = $l0 + 12; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$t51 = ($l5 < (unpack('V', $__astroPHP_M, $t50)[1]));
if ($t51) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t52 = $l0 + 16; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = $l2; $t54 = ((unpack('V', $__astroPHP_M, $t52)[1]) + $l5) & 0xFFFFFFFF; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
} while (false);
C1083::f1083($l0, $l2);
$t55 = $l2 + 4; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l5 = unpack('V', $__astroPHP_M, $t55)[1];
$t56 = ($l5 === 0);
if ($t56) { break 2; }
do {
$t57 = $l0 + 8; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l5 = ($l5 - (unpack('V', $__astroPHP_M, $t57)[1])) & 0xFFFFFFFF;
$t58 = $l0 + 12; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$t59 = ($l5 < (unpack('V', $__astroPHP_M, $t58)[1]));
if ($t59) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
break 3;
} while (false);
$t60 = $l0 + 16; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = $l2 + 4; $t62 = ((unpack('V', $__astroPHP_M, $t60)[1]) + $l5) & 0xFFFFFFFF; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
break 2;
} while (false);
C1085::f1085($l0, $l2);
} while (false);
do {
$t63 = $l1 + 32; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l2 = unpack('V', $__astroPHP_M, $t63)[1];
$t64 = ($l2 === 0);
if ($t64) { break 1; }
do {
$t65 = $l2; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l5 = unpack('V', $__astroPHP_M, $t65)[1];
$t66 = ($l5 === 0);
if ($t66) { break 1; }
do {
$t67 = $l0 + 8; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l5 = ($l5 - (unpack('V', $__astroPHP_M, $t67)[1])) & 0xFFFFFFFF;
$t68 = $l0 + 12; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$t69 = ($l5 < (unpack('V', $__astroPHP_M, $t68)[1]));
if ($t69) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t70 = $l0 + 16; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$t71 = $l2; $t72 = ((unpack('V', $__astroPHP_M, $t70)[1]) + $l5) & 0xFFFFFFFF; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
} while (false);
C1031::f1031($l0, ($l2 + 8) & 0xFFFFFFFF);
$t73 = $l2 + 4; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l5 = unpack('V', $__astroPHP_M, $t73)[1];
$t74 = ($l5 === 0);
if ($t74) { break 1; }
do {
$t75 = $l0 + 8; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$l5 = ($l5 - (unpack('V', $__astroPHP_M, $t75)[1])) & 0xFFFFFFFF;
$t76 = $l0 + 12; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$t77 = ($l5 < (unpack('V', $__astroPHP_M, $t76)[1]));
if ($t77) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t78 = $l0 + 16; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$t79 = $l2 + 4; $t80 = ((unpack('V', $__astroPHP_M, $t78)[1]) + $l5) & 0xFFFFFFFF; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255); $__astroPHP_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroPHP_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroPHP_M[$t79 + 3] = chr(($t80 >> 24) & 255);
} while (false);
do {
$t81 = $l1 + 36; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l2 = unpack('V', $__astroPHP_M, $t81)[1];
$t82 = ($l2 === 0);
if ($t82) { break 1; }
C1029::f1029($l0, $l2);
} while (false);
do {
$t83 = $l1 + 4; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l2 = unpack('V', $__astroPHP_M, $t83)[1];
$t84 = ($l2 === 0);
if ($t84) { break 1; }
do {
$t85 = $l0 + 8; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t85)[1])) & 0xFFFFFFFF;
$t86 = $l0 + 12; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$t87 = ($l2 < (unpack('V', $__astroPHP_M, $t86)[1]));
if ($t87) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t88 = $l0 + 16; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$t89 = $l1 + 4; $t90 = ((unpack('V', $__astroPHP_M, $t88)[1]) + $l2) & 0xFFFFFFFF; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
