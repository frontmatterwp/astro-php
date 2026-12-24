<?php
namespace AstroPHP\Internal\Generated;
final class C452 {
public static function f452($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = (($l1 & 255) === (ord($__astroPHP_M[$t0])));
if ($t1) { break 1; }
C149::f149($l0, $l1);
} while (false);
$t2 = $l0 + 292; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l0 + 548; $t4 = unpack('V', $__astroPHP_M, $t2)[1]; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 56; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l0 + 48; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l0 + 64; $t8 = ((unpack('V', $__astroPHP_M, $t5)[1]) - (unpack('V', $__astroPHP_M, $t6)[1])) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = C461::f461($l0);
$l1 = $t9;
$t10 = $l0 + 208; $t11 = $l1; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255);
$t12 = $l0 + 72; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$l2 = ((unpack('P', $__astroPHP_M, $t12)[1]) & -256) | ($l1 & 255);
$t13 = $l0 + 72; $t14 = $l2; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l0 + 56; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l0 + 48; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l0 + 64; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$l3 = unpack('P', $__astroPHP_M, $t17)[1];
$l4 = (((((unpack('V', $__astroPHP_M, $t15)[1]) - (unpack('V', $__astroPHP_M, $t16)[1])) & 0xFFFFFFFF)) << (32 & 63)) | ($l3 & 4294967295);
$t18 = $l0 + 64; $t19 = $l4; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
do {
$t20 = $l0 + 200; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l1 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l0 + 184; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l5 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = ($l1 >= $l5);
if ($t22) { break 1; }
$l6 = ($l3 & 0xFFFFFFFF);
$l1 = ($l1 << (4 & 31)) & 0xFFFFFFFF;
$l7 = ((($l5 << (4 & 31)) & 0xFFFFFFFF) - $l1) & 0xFFFFFFFF;
$t23 = $l0 + 180; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l1 = ((($l1 + (unpack('V', $__astroPHP_M, $t23)[1])) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
$t24 = $l1; $t25 = $l6; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = (($l1 + 5) & 0xFFFFFFFF); $t27 = 0; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255);
$l8 = ($l7 + 4294967280) & 0xFFFFFFFF;
$l7 = $l8;
$l1 = ($l1 + 16) & 0xFFFFFFFF;
$t28 = $l8;
if ($t28) { continue 1; }
break;
}
$t29 = $l0 + 200; $t30 = $l5; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
} while (false);
$t31 = $l0 + 288; $t32 = $l4; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
__st64($__astroPHP_M, $t31, $t32);
$t33 = $l0 + 72; $t34 = 0; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
__st64($__astroPHP_M, $t33, $t34);
$t35 = $l0 + 64; $t36 = 0; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
$t37 = $l0 + 204; $t38 = 0; if ($t37 < 0 || $t37 + 2 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255);
$t39 = $l0 + 296; $t40 = $l2; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
