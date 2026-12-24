<?php
namespace AstroPHP\Internal\Generated;
final class C629 {
public static function f629($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l1 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
do {
do {
do {
$t0 = $l0 + 312; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) === 0);
if ($t1) { break 1; }
$l2 = 0;
break 2;
} while (false);
$l2 = 0;
do {
do {
do {
do {
$t2 = $l0 + 296; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = ((ord($__astroPHP_M[$t2])) + 4294967189) & 0xFFFFFFFF;
if ($t3 === 0) { break 4; } elseif ($t3 === 1) { break 5; } elseif ($t3 === 2) { break 5; } elseif ($t3 === 3) { break 5; } elseif ($t3 === 4) { break 2; } elseif ($t3 === 5) { break 5; } elseif ($t3 === 6) { break 5; } elseif ($t3 === 7) { break 5; } elseif ($t3 === 8) { break 5; } elseif ($t3 === 9) { break 5; } elseif ($t3 === 10) { break 5; } elseif ($t3 === 11) { break 5; } elseif ($t3 === 12) { break 5; } elseif ($t3 === 13) { break 5; } elseif ($t3 === 14) { break 5; } elseif ($t3 === 15) { break 5; } elseif ($t3 === 16) { break 5; } elseif ($t3 === 17) { break 5; } elseif ($t3 === 18) { break 5; } elseif ($t3 === 19) { break 5; } elseif ($t3 === 20) { break 5; } elseif ($t3 === 21) { break 5; } elseif ($t3 === 22) { break 5; } elseif ($t3 === 23) { break 5; } elseif ($t3 === 24) { break 5; } elseif ($t3 === 25) { break 5; } elseif ($t3 === 26) { break 5; } elseif ($t3 === 27) { break 5; } elseif ($t3 === 28) { break 2; } elseif ($t3 === 29) { break 1; } else { break 5; }
} while (false);
C470::f470($l1, $l0, 3);
$t4 = $l1; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l9 = unpack('P', $__astroPHP_M, $t4)[1];
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$l10 = unpack('P', $__astroPHP_M, $t5)[1];
break 2;
} while (false);
C470::f470($l1, $l0, 2);
$t6 = $l1; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l9 = unpack('P', $__astroPHP_M, $t6)[1];
$t7 = $l1 + 8; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$l10 = unpack('P', $__astroPHP_M, $t7)[1];
} while (false);
$t8 = $l0 + 288; $t9 = $l9; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
__st64($__astroPHP_M, $t8, $t9);
$t10 = $l0 + 296; $t11 = $l10; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
} while (false);
$t12 = $l0 + 288; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$l9 = unpack('P', $__astroPHP_M, $t12)[1];
$l3 = ((__shru64($l9, 32)) & 0xFFFFFFFF);
$l2 = ($l9 & 0xFFFFFFFF);
do {
$t13 = $l0 + 296; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = ((ord($__astroPHP_M[$t13])) === 107);
if ($t14) { break 1; }
C149::f149($l0, 107);
} while (false);
$t15 = $l0 + 292; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l0 + 548; $t17 = unpack('V', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
C151::f151($l1, $l0);
$t18 = $l1; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$l9 = unpack('P', $__astroPHP_M, $t18)[1];
$t19 = $l1 + 8; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l0 + 296; $t21 = unpack('P', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$t22 = $l0 + 288; $t23 = $l9; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
C183::f183($l1, $l0, 130, 100, $l2, $l3);
$t24 = $l1 + 8; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$l10 = unpack('P', $__astroPHP_M, $t24)[1];
$t25 = $l1 + 4; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l3 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = $l1; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l4 = unpack('V', $__astroPHP_M, $t26)[1];
do {
$t27 = $l0 + 296; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$t28 = ((ord($__astroPHP_M[$t27])) === 130);
if ($t28) { break 1; }
C149::f149($l0, 130);
} while (false);
$t29 = $l0 + 292; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = $l0 + 548; $t31 = unpack('V', $__astroPHP_M, $t29)[1]; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
C151::f151($l1, $l0);
$t32 = $l1; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$l9 = unpack('P', $__astroPHP_M, $t32)[1];
$t33 = $l1 + 8; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$t34 = $l0 + 296; $t35 = unpack('P', $__astroPHP_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
__st64($__astroPHP_M, $t34, $t35);
$t36 = $l0 + 288; $t37 = $l9; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
$t38 = $l0 + 548; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l5 = unpack('V', $__astroPHP_M, $t38)[1];
do {
$t39 = $l3;
if ($t39) { break 1; }
$t40 = C791::f791($l2, $l5);
$l6 = $t40;
do {
$t41 = $l0 + 328; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l7 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = $l0 + 320; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = ($l7 !== (unpack('V', $__astroPHP_M, $t42)[1]));
if ($t43) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t44 = $l0 + 324; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = (((unpack('V', $__astroPHP_M, $t44)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t46 = $l6; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l0 + 328; $t48 = ($l7 + 1) & 0xFFFFFFFF; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
} while (false);
do {
do {
$t49 = $l0 + 544; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l8 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = $l8 + 8; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l7 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = $l7 + 16; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l6 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = ($l6 >= 28);
if ($t52) { break 1; }
$l0 = 0;
break 2;
} while (false);
$l0 = 0;
$l6 = (($l6 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t53 = $l7; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = ($l6 < (unpack('V', $__astroPHP_M, $t53)[1]));
if ($t54) { break 1; }
$t55 = $l7 + 16; $t56 = $l6; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$l0 = $l6;
} while (false);
$l7 = $l0;
$l0 = $l7;
do {
$t57 = $l7;
if ($t57) { break 1; }
$t58 = C1786::f1786($l8, 4, 28);
$l0 = $t58;
} while (false);
$l0 = $l0;
$t59 = ($l0 === 0);
if ($t59) { break 2; }
$t60 = $l0 + 24; $t61 = 4294967295; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l0 + 16; $t63 = $l10; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
__st64($__astroPHP_M, $t62, $t63);
$t64 = $l0 + 12; $t65 = $l3; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l0 + 8; $t67 = $l4; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l0 + 4; $t69 = $l5; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l0; $t71 = $l2; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$l2 = $l0;
} while (false);
$__astroPHP_G0 = ($l1 + 32) & 0xFFFFFFFF;
$s0 = $l2;
return $s0;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
