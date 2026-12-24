<?php
namespace AstroPHP\Internal\Generated;
final class C582 {
public static function f582($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l7 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l7;
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = C583::f583(ord($__astroPHP_M[$t0]));
$l8 = $t1;
do {
$t2 = $l5; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ((unpack('V', $__astroPHP_M, $t2)[1]) !== 1);
if ($t3) { break 1; }
do {
$t4 = (($l3 & 255) + 4294967286) & 0xFFFFFFFF;
if ($t4 === 0) { break 1; } elseif ($t4 === 1) { break 2; } elseif ($t4 === 2) { break 2; } elseif ($t4 === 3) { break 2; } elseif ($t4 === 4) { break 2; } elseif ($t4 === 5) { break 2; } elseif ($t4 === 6) { break 2; } elseif ($t4 === 7) { break 2; } elseif ($t4 === 8) { break 2; } elseif ($t4 === 9) { break 2; } elseif ($t4 === 10) { break 2; } elseif ($t4 === 11) { break 2; } elseif ($t4 === 12) { break 2; } elseif ($t4 === 13) { break 1; } else { break 2; }
} while (false);
$t5 = $l5 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l5 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = C584::f584(unpack('V', $__astroPHP_M, $t5)[1], unpack('V', $__astroPHP_M, $t6)[1]);
$l9 = $t7;
do {
$t8 = $l1 + 328; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l5 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l1 + 320; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = ($l5 !== (unpack('V', $__astroPHP_M, $t9)[1]));
if ($t10) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t11 = $l1 + 324; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = (((unpack('V', $__astroPHP_M, $t11)[1]) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t13 = $l9; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l1 + 328; $t15 = ($l5 + 1) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
C585::f585(($l7 + 8) & 0xFFFFFFFF, $l3, $l4, $l1);
$t16 = $l7 + 12; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l5 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l7 + 8; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$l4 = ord($__astroPHP_M[$t17]);
do {
$t18 = $l1 + 296; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = (((((((unpack('P', $__astroPHP_M, $t18)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t19) { break 1; }
$t20 = $l1 + 298; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$t21 = (((ord($__astroPHP_M[$t20])) & 1) === 0);
if ($t21) { break 1; }
$t22 = $l1 + 288; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$l13 = unpack('P', $__astroPHP_M, $t22)[1];
C150::f150($l1, ($l13 & 0xFFFFFFFF), ((__shru64($l13, 32)) & 0xFFFFFFFF));
} while (false);
$t23 = $l1 + 292; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = $l1 + 548; $t25 = unpack('V', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
C151::f151(($l7 + 16) & 0xFFFFFFFF, $l1);
$t26 = $l7 + 16; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$l13 = unpack('P', $__astroPHP_M, $t26)[1];
$t27 = $l7 + 24; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$t28 = $l1 + 296; $t29 = unpack('P', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
$t30 = $l1 + 288; $t31 = $l13; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
C177::f177($l7, $l1, $l6);
$t32 = $l1 + 548; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l6 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = $l7 + 4; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l9 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = $l7; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$l10 = ord($__astroPHP_M[$t34]);
do {
do {
$t35 = $l1 + 544; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l11 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = $l11 + 8; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l3 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = $l3 + 16; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l12 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = ($l12 >= 32);
if ($t38) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l12 = (($l12 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t39 = $l3; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = ($l12 < (unpack('V', $__astroPHP_M, $t39)[1]));
if ($t40) { break 1; }
$t41 = $l3 + 16; $t42 = $l12; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$l1 = $l12;
} while (false);
$l3 = $l1;
$l1 = $l3;
do {
$t43 = $l3;
if ($t43) { break 1; }
$t44 = C1786::f1786($l11, 4, 32);
$l1 = $t44;
} while (false);
do {
$l1 = $l1;
$t45 = ($l1 === 0);
if ($t45) { break 1; }
$t46 = $l1 + 28; $t47 = $l8 & 255; if ($t46 < 0 || $t46 + 1 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255);
$t48 = $l1 + 24; $t49 = 4294967295; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l1 + 16; $t51 = $l10; if ($t50 < 0 || $t50 + 1 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255);
$t52 = $l1 + 8; $t53 = $l4; if ($t52 < 0 || $t52 + 1 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255);
$t54 = $l1 + 4; $t55 = $l6; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l1; $t57 = $l2; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l1 + 20; $t59 = $l9; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l1 + 12; $t61 = $l5; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l0 + 4; $t63 = $l1; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l0; $t65 = 12; if ($t64 < 0 || $t64 + 1 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255);
$__astroPHP_G0 = ($l7 + 32) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
