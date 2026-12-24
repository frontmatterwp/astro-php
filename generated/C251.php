<?php
namespace AstroPHP\Internal\Generated;
final class C251 {
public static function f251($l0, $l1) {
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
$l9 = 0;
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l3 = ((unpack('P', $__astroPHP_M, $t0)[1]) & 0xFFFFFFFF);
$t1 = (($l3 & 255) + 4294967239) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 1; } elseif ($t1 === 3) { break 3; } elseif ($t1 === 4) { break 1; } elseif ($t1 === 5) { break 1; } elseif ($t1 === 6) { break 1; } elseif ($t1 === 7) { break 1; } elseif ($t1 === 8) { break 4; } elseif ($t1 === 9) { break 1; } elseif ($t1 === 10) { break 1; } elseif ($t1 === 11) { break 1; } elseif ($t1 === 12) { break 1; } elseif ($t1 === 13) { break 1; } elseif ($t1 === 14) { break 1; } elseif ($t1 === 15) { break 1; } elseif ($t1 === 16) { break 1; } elseif ($t1 === 17) { break 5; } else { break 1; }
} while (false);
$t2 = $l1 + 553; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l3 = ord($__astroPHP_M[$t2]);
$t3 = $l1 + 553; $t4 = $l3 & 223; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255);
C792::f792($l2, $l1);
$t5 = $l2 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l4 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l2; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l5 = ord($__astroPHP_M[$t6]);
$t7 = $l1 + 553; $t8 = $l3; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255);
$l1 = $l4;
$l3 = $l5;
break 5;
} while (false);
$t9 = $l1 + 288; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l9 = unpack('P', $__astroPHP_M, $t9)[1];
$l4 = ($l9 & 0xFFFFFFFF);
do {
$t10 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t10) { break 1; }
$t11 = $l1 + 298; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = (((ord($__astroPHP_M[$t11])) & 1) === 0);
if ($t12) { break 1; }
C150::f150($l1, $l4, ((__shru64($l9, 32)) & 0xFFFFFFFF));
} while (false);
$t13 = $l1 + 292; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l1 + 548; $t15 = unpack('V', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
C151::f151(($l2 + 32) & 0xFFFFFFFF, $l1);
$t16 = $l2 + 32; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$l9 = unpack('P', $__astroPHP_M, $t16)[1];
$t17 = $l2 + 40; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$t18 = $l1 + 296; $t19 = unpack('P', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
$t20 = $l1 + 288; $t21 = $l9; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$t22 = C758::f758($l1);
$l5 = $t22;
$t23 = $l1 + 548; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l6 = unpack('V', $__astroPHP_M, $t23)[1];
do {
do {
$t24 = $l1 + 544; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l7 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l7 + 8; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l3 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = $l3 + 16; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l8 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = ($l8 >= 16);
if ($t27) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l8 = (($l8 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t28 = $l3; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = ($l8 < (unpack('V', $__astroPHP_M, $t28)[1]));
if ($t29) { break 1; }
$t30 = $l3 + 16; $t31 = $l8; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$l1 = $l8;
} while (false);
$l3 = $l1;
$l1 = $l3;
do {
$t32 = $l3;
if ($t32) { break 1; }
$t33 = C1786::f1786($l7, 4, 16);
$l1 = $t33;
} while (false);
$l1 = $l1;
$t34 = ($l1 === 0);
if ($t34) { break 5; }
$t35 = $l1 + 12; $t36 = 4294967295; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l1 + 8; $t38 = $l5; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l1 + 4; $t40 = $l6; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l1; $t42 = $l4; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$l1 = $l1;
$l3 = 20;
break 4;
} while (false);
C773::f773(($l2 + 8) & 0xFFFFFFFF, $l1, 0);
$t43 = $l2 + 12; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l1 = unpack('V', $__astroPHP_M, $t43)[1];
$l3 = 29;
break 3;
} while (false);
C773::f773(($l2 + 16) & 0xFFFFFFFF, $l1, 2);
$t44 = $l2 + 20; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l1 = unpack('V', $__astroPHP_M, $t44)[1];
$l3 = 29;
break 2;
} while (false);
C773::f773(($l2 + 24) & 0xFFFFFFFF, $l1, 1);
$t45 = $l2 + 28; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l1 = unpack('V', $__astroPHP_M, $t45)[1];
$l3 = 29;
} while (false);
$t46 = $l0; $t47 = $l3; if ($t46 < 0 || $t46 + 1 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255);
$t48 = $l0 + 4; $t49 = $l1; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
