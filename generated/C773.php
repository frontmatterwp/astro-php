<?php
namespace AstroPHP\Internal\Generated;
final class C773 {
public static function f773($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l11 = unpack('P', $__astroPHP_M, $t0)[1];
$l4 = ($l11 & 0xFFFFFFFF);
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$t2 = (((((((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t2) { break 1; }
$t3 = $l1 + 298; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = (((ord($__astroPHP_M[$t3])) & 1) === 0);
if ($t4) { break 1; }
C150::f150($l1, $l4, ((__shru64($l11, 32)) & 0xFFFFFFFF));
} while (false);
$t5 = $l1 + 292; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1 + 548; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C151::f151(($l3 + 16) & 0xFFFFFFFF, $l1);
$t8 = $l3 + 16; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l11 = unpack('P', $__astroPHP_M, $t8)[1];
$t9 = $l3 + 24; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l1 + 296; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 288; $t13 = $l11; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$t14 = $l1 + 548; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l5 = unpack('V', $__astroPHP_M, $t14)[1];
C251::f251(($l3 + 8) & 0xFFFFFFFF, $l1);
$t15 = $l3 + 12; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l6 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l3 + 8; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$l7 = ord($__astroPHP_M[$t16]);
do {
$t17 = (($l2 & 255) !== 2);
if ($t17) { break 1; }
do {
$t18 = (($l7 & 255) + 4294967282) & 0xFFFFFFFF;
if ($t18 === 0) { break 2; } elseif ($t18 === 1) { break 1; } elseif ($t18 === 2) { break 1; } elseif ($t18 === 3) { break 1; } elseif ($t18 === 4) { break 1; } elseif ($t18 === 5) { break 1; } elseif ($t18 === 6) { break 1; } elseif ($t18 === 7) { break 1; } elseif ($t18 === 8) { break 1; } elseif ($t18 === 9) { break 1; } elseif ($t18 === 10) { break 1; } elseif ($t18 === 11) { break 1; } elseif ($t18 === 12) { break 1; } elseif ($t18 === 13) { break 2; } else { break 1; }
} while (false);
$t19 = C774::f774($l4, $l5);
$l8 = $t19;
do {
$t20 = $l1 + 328; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l5 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l1 + 320; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = ($l5 !== (unpack('V', $__astroPHP_M, $t21)[1]));
if ($t22) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t23 = $l1 + 324; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = (((unpack('V', $__astroPHP_M, $t23)[1]) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t25 = $l8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l1 + 328; $t27 = ($l5 + 1) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
} while (false);
$t28 = $l1 + 548; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l8 = unpack('V', $__astroPHP_M, $t28)[1];
do {
do {
$t29 = $l1 + 544; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l9 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = $l9 + 8; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l5 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l5 + 16; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l10 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = ($l10 >= 24);
if ($t32) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l10 = (($l10 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t33 = $l5; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = ($l10 < (unpack('V', $__astroPHP_M, $t33)[1]));
if ($t34) { break 1; }
$t35 = $l5 + 16; $t36 = $l10; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$l1 = $l10;
} while (false);
$l5 = $l1;
$l1 = $l5;
do {
$t37 = $l5;
if ($t37) { break 1; }
$t38 = C1786::f1786($l9, 4, 24);
$l1 = $t38;
} while (false);
do {
$l1 = $l1;
$t39 = ($l1 === 0);
if ($t39) { break 1; }
$t40 = $l1 + 20; $t41 = $l2; if ($t40 < 0 || $t40 + 1 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255);
$t42 = $l1 + 16; $t43 = 4294967295; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l1 + 8; $t45 = $l7; if ($t44 < 0 || $t44 + 1 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255);
$t46 = $l1 + 4; $t47 = $l8; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l1; $t49 = $l4; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l1 + 12; $t51 = $l6; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l0 + 4; $t53 = $l1; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l0; $t55 = 29; if ($t54 < 0 || $t54 + 1 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
