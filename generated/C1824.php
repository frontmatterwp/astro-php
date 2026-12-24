<?php
namespace AstroPHP\Internal\Generated;
final class C1824 {
public static function f1824($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$l4 = ($l0 + 4294967292) & 0xFFFFFFFF;
$t0 = $l4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l5 = unpack('V', $__astroPHP_M, $t0)[1];
$l6 = $l5 & 4294967288;
$l7 = $l5 & 3;
$t1 = ($l6 < (((($l7) ? 4 : 8) + $l1) & 0xFFFFFFFF));
if ($t1) { break 1; }
$l8 = ($l1 + 39) & 0xFFFFFFFF;
do {
$t2 = ($l7 === 0);
if ($t2) { break 1; }
$t3 = ($l6 > $l8);
if ($t3) { break 3; }
} while (false);
do {
$t4 = ($l2 < 9);
if ($t4) { break 1; }
do {
$t5 = C1819::f1819($l2, $l3);
$l2 = $t5;
$t6 = $l2;
if ($t6) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
$l3 = (($l1 < $l3)) ? $l1 : $l3;
$t7 = ($l3 === 0);
if ($t7) { break 1; }
__copy($__astroPHP_M, $l2, $l0, $l3);
} while (false);
$t8 = $l4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l3 = unpack('V', $__astroPHP_M, $t8)[1];
$l7 = $l3 & 4294967288;
$l3 = $l3 & 3;
$t9 = ($l7 < (((($l3) ? 4 : 8) + $l1) & 0xFFFFFFFF));
if ($t9) { break 4; }
$t10 = ($l3 === 0);
if ($t10) { break 9; }
$t11 = ($l7 > $l8);
if ($t11) { break 5; }
break 9;
} while (false);
$l2 = 0;
$t12 = 0 + 1173740; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l9 = unpack('V', $__astroPHP_M, $t12)[1];
$l1 = ((((4294967248 - $l9) & 0xFFFFFFFF) & 4294967287) + 4294967293) & 0xFFFFFFFF;
$t13 = ($l3 >= ((($l1 < 4294967232)) ? $l1 : 4294967232));
if ($t13) { break 9; }
$l1 = (($l3 < 11)) ? 16 : ((($l3 + 11) & 0xFFFFFFFF) & 4294967288);
$l8 = ($l0 + 4294967288) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
$t14 = ($l7 === 0);
if ($t14) { break 1; }
$l7 = ($l8 + $l6) & 0xFFFFFFFF;
$t15 = ($l6 >= $l1);
if ($t15) { break 4; }
$t16 = 0 + 1173716; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = ($l7 === (unpack('V', $__astroPHP_M, $t16)[1]));
if ($t17) { break 5; }
$t18 = 0 + 1173712; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = ($l7 === (unpack('V', $__astroPHP_M, $t18)[1]));
if ($t19) { break 3; }
$t20 = $l7 + 4; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l5 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l5 & 2;
if ($t21) { break 12; }
$l9 = $l5 & 4294967288;
$l5 = ($l9 + $l6) & 0xFFFFFFFF;
$t22 = ($l5 < $l1);
if ($t22) { break 12; }
C1825::f1825($l7, $l9);
$l7 = ($l5 - $l1) & 0xFFFFFFFF;
$t23 = ($l7 < 16);
if ($t23) { break 2; }
$t24 = $l4; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = $l4; $t26 = ($l1 | ((unpack('V', $__astroPHP_M, $t24)[1]) & 1)) | 2; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$l1 = ($l8 + $l1) & 0xFFFFFFFF;
$t27 = $l1 + 4; $t28 = $l7 | 3; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$l5 = ($l8 + $l5) & 0xFFFFFFFF;
$t29 = $l5 + 4; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = $l5 + 4; $t31 = (unpack('V', $__astroPHP_M, $t29)[1]) | 1; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
C1826::f1826($l1, $l7);
break 11;
} while (false);
$t32 = ($l1 < 256);
if ($t32) { break 11; }
$t33 = ($l6 <= $l1);
if ($t33) { break 11; }
$t34 = ($l8 === 0);
if ($t34) { break 11; }
$t35 = ((($l6 - $l1) & 0xFFFFFFFF) > (($l9 << (1 & 31)) & 0xFFFFFFFF));
if ($t35) { break 11; }
$s0 = $l0;
return $s0;
} while (false);
$t36 = $l4; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = $l4; $t38 = ($l5 | ((unpack('V', $__astroPHP_M, $t36)[1]) & 1)) | 2; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$l1 = ($l8 + $l5) & 0xFFFFFFFF;
$t39 = $l1 + 4; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = $l1 + 4; $t41 = (unpack('V', $__astroPHP_M, $t39)[1]) | 1; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
break 9;
} while (false);
$t42 = 0 + 1173704; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l7 = ((unpack('V', $__astroPHP_M, $t42)[1]) + $l6) & 0xFFFFFFFF;
$t43 = ($l7 < $l1);
if ($t43) { break 9; }
do {
do {
$l6 = ($l7 - $l1) & 0xFFFFFFFF;
$t44 = ($l6 > 15);
if ($t44) { break 1; }
$t45 = $l4; $t46 = (($l5 & 1) | $l7) | 2; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$l1 = ($l8 + $l7) & 0xFFFFFFFF;
$t47 = $l1 + 4; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = $l1 + 4; $t49 = (unpack('V', $__astroPHP_M, $t47)[1]) | 1; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$l6 = 0;
$l1 = 0;
break 2;
} while (false);
$t50 = $l4; $t51 = ($l1 | ($l5 & 1)) | 2; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$l1 = ($l8 + $l1) & 0xFFFFFFFF;
$t52 = $l1 + 4; $t53 = $l6 | 1; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$l7 = ($l8 + $l7) & 0xFFFFFFFF;
$t54 = $l7; $t55 = $l6; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l7 + 4; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = $l7 + 4; $t58 = (unpack('V', $__astroPHP_M, $t56)[1]) & 4294967294; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
} while (false);
$t59 = 0 + 1173712; $t60 = $l1; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = 0 + 1173704; $t62 = $l6; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
break 8;
} while (false);
$l6 = ($l6 - $l1) & 0xFFFFFFFF;
$t63 = ($l6 <= 15);
if ($t63) { break 7; }
$t64 = $l4; $t65 = ($l1 | ($l5 & 1)) | 2; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$l1 = ($l8 + $l1) & 0xFFFFFFFF;
$t66 = $l1 + 4; $t67 = $l6 | 3; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l7 + 4; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$t69 = $l7 + 4; $t70 = (unpack('V', $__astroPHP_M, $t68)[1]) | 1; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
C1826::f1826($l1, $l6);
break 7;
} while (false);
$t71 = 0 + 1173708; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l7 = ((unpack('V', $__astroPHP_M, $t71)[1]) + $l6) & 0xFFFFFFFF;
$t72 = ($l7 > $l1);
if ($t72) { break 5; }
break 7;
} while (false);
C1867::f1867(1151128, 46, 1151176);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1867::f1867(1151192, 46, 1151240);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1867::f1867(1151128, 46, 1151176);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1867::f1867(1151192, 46, 1151240);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t73 = $l4; $t74 = ($l1 | ($l5 & 1)) | 2; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$l5 = ($l8 + $l1) & 0xFFFFFFFF;
$l1 = ($l7 - $l1) & 0xFFFFFFFF;
$t75 = $l5 + 4; $t76 = $l1 | 1; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = 0 + 1173708; $t78 = $l1; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255); $__astroPHP_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroPHP_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroPHP_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = 0 + 1173716; $t80 = $l5; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255); $__astroPHP_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroPHP_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroPHP_M[$t79 + 3] = chr(($t80 >> 24) & 255);
} while (false);
$t81 = ($l8 === 0);
if ($t81) { break 1; }
$s0 = $l0;
return $s0;
} while (false);
$t82 = C1820::f1820($l3);
$l1 = $t82;
$t83 = ($l1 === 0);
if ($t83) { break 2; }
do {
$t84 = $l4; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l2 = unpack('V', $__astroPHP_M, $t84)[1];
$l2 = ((($l2 & 3) ? 4294967292 : 4294967288) + ($l2 & 4294967288)) & 0xFFFFFFFF;
$l3 = (($l2 < $l3)) ? $l2 : $l3;
$t85 = $l3;
if ($t85) { break 1; }
$l2 = $l1;
break 2;
} while (false);
__copy($__astroPHP_M, $l1, $l0, $l3);
$l2 = $l1;
} while (false);
C1823::f1823($l0);
} while (false);
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
