<?php
namespace AstroPHP\Internal\Generated;
final class C777 {
public static function f777($l0) {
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
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l9 = unpack('P', $__astroPHP_M, $t0)[1];
$t1 = (($l9 & 256) === 0);
if ($t1) { break 1; }
$l2 = 0;
break 2;
} while (false);
do {
$t2 = $l0 + 312; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ((unpack('V', $__astroPHP_M, $t2)[1]) === 0);
if ($t3) { break 1; }
$l2 = 0;
break 2;
} while (false);
$l2 = 0;
do {
do {
do {
do {
$t4 = (((($l9 & 0xFFFFFFFF)) & 255) + 4294967189) & 0xFFFFFFFF;
if ($t4 === 0) { break 4; } elseif ($t4 === 1) { break 5; } elseif ($t4 === 2) { break 5; } elseif ($t4 === 3) { break 5; } elseif ($t4 === 4) { break 2; } elseif ($t4 === 5) { break 5; } elseif ($t4 === 6) { break 5; } elseif ($t4 === 7) { break 5; } elseif ($t4 === 8) { break 5; } elseif ($t4 === 9) { break 5; } elseif ($t4 === 10) { break 5; } elseif ($t4 === 11) { break 5; } elseif ($t4 === 12) { break 5; } elseif ($t4 === 13) { break 5; } elseif ($t4 === 14) { break 5; } elseif ($t4 === 15) { break 5; } elseif ($t4 === 16) { break 5; } elseif ($t4 === 17) { break 5; } elseif ($t4 === 18) { break 5; } elseif ($t4 === 19) { break 5; } elseif ($t4 === 20) { break 5; } elseif ($t4 === 21) { break 5; } elseif ($t4 === 22) { break 5; } elseif ($t4 === 23) { break 5; } elseif ($t4 === 24) { break 5; } elseif ($t4 === 25) { break 5; } elseif ($t4 === 26) { break 5; } elseif ($t4 === 27) { break 5; } elseif ($t4 === 28) { break 2; } elseif ($t4 === 29) { break 1; } else { break 5; }
} while (false);
C470::f470($l1, $l0, 3);
$t5 = $l1; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$l9 = unpack('P', $__astroPHP_M, $t5)[1];
$t6 = $l1 + 8; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l10 = unpack('P', $__astroPHP_M, $t6)[1];
break 2;
} while (false);
C470::f470($l1, $l0, 2);
$t7 = $l1; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$l9 = unpack('P', $__astroPHP_M, $t7)[1];
$t8 = $l1 + 8; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l10 = unpack('P', $__astroPHP_M, $t8)[1];
} while (false);
$t9 = $l0 + 288; $t10 = $l9; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
$t11 = $l0 + 296; $t12 = $l10; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
} while (false);
$t13 = $l0 + 288; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$l9 = unpack('P', $__astroPHP_M, $t13)[1];
$l3 = ((__shru64($l9, 32)) & 0xFFFFFFFF);
$l2 = ($l9 & 0xFFFFFFFF);
do {
$t14 = $l0 + 296; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$t15 = ((ord($__astroPHP_M[$t14])) === 107);
if ($t15) { break 1; }
C149::f149($l0, 107);
} while (false);
$t16 = $l0 + 292; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l0 + 548; $t18 = unpack('V', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
C151::f151($l1, $l0);
$t19 = $l1; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$l9 = unpack('P', $__astroPHP_M, $t19)[1];
$t20 = $l1 + 8; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$t21 = $l0 + 296; $t22 = unpack('P', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
$t23 = $l0 + 288; $t24 = $l9; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
C183::f183($l1, $l0, 130, 100, $l2, $l3);
$t25 = $l1 + 8; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$l10 = unpack('P', $__astroPHP_M, $t25)[1];
$t26 = $l1 + 4; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l3 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = $l1; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l4 = unpack('V', $__astroPHP_M, $t27)[1];
do {
$t28 = $l0 + 296; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$t29 = ((ord($__astroPHP_M[$t28])) === 130);
if ($t29) { break 1; }
C149::f149($l0, 130);
} while (false);
$t30 = $l0 + 292; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = $l0 + 548; $t32 = unpack('V', $__astroPHP_M, $t30)[1]; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
C151::f151($l1, $l0);
$t33 = $l1; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$l9 = unpack('P', $__astroPHP_M, $t33)[1];
$t34 = $l1 + 8; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$t35 = $l0 + 296; $t36 = unpack('P', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
$t37 = $l0 + 288; $t38 = $l9; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
__st64($__astroPHP_M, $t37, $t38);
$t39 = $l0 + 548; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l5 = unpack('V', $__astroPHP_M, $t39)[1];
do {
$t40 = $l3;
if ($t40) { break 1; }
$t41 = C791::f791($l2, $l5);
$l6 = $t41;
do {
$t42 = $l0 + 328; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l7 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = $l0 + 320; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = ($l7 !== (unpack('V', $__astroPHP_M, $t43)[1]));
if ($t44) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t45 = $l0 + 324; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = (((unpack('V', $__astroPHP_M, $t45)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t47 = $l6; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l0 + 328; $t49 = ($l7 + 1) & 0xFFFFFFFF; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
} while (false);
do {
do {
$t50 = $l0 + 544; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l8 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = $l8 + 8; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l7 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = $l7 + 16; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l6 = unpack('V', $__astroPHP_M, $t52)[1];
$t53 = ($l6 >= 28);
if ($t53) { break 1; }
$l0 = 0;
break 2;
} while (false);
$l0 = 0;
$l6 = (($l6 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t54 = $l7; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = ($l6 < (unpack('V', $__astroPHP_M, $t54)[1]));
if ($t55) { break 1; }
$t56 = $l7 + 16; $t57 = $l6; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$l0 = $l6;
} while (false);
$l7 = $l0;
$l0 = $l7;
do {
$t58 = $l7;
if ($t58) { break 1; }
$t59 = C1786::f1786($l8, 4, 28);
$l0 = $t59;
} while (false);
$l0 = $l0;
$t60 = ($l0 === 0);
if ($t60) { break 2; }
$t61 = $l0 + 24; $t62 = 4294967295; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l0 + 16; $t64 = $l10; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
__st64($__astroPHP_M, $t63, $t64);
$t65 = $l0 + 12; $t66 = $l3; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l0 + 8; $t68 = $l4; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l0 + 4; $t70 = $l5; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l0; $t72 = $l2; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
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
