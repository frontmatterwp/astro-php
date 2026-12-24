<?php
namespace AstroPHP\Internal\Generated;
final class C907 {
public static function f907($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) === 0);
if ($t1) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l1 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l0 = unpack('V', $__astroPHP_M, $t3)[1];
do {
do {
$t4 = $l1 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l1 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = ($l1 !== 4);
if ($t5) { break 1; }
do {
$t6 = $l0; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ((unpack('V', $__astroPHP_M, $t6)[1]) !== 1634038369);
if ($t7) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$l2 = 1;
$t8 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = ((unpack('V', $__astroPHP_M, $t8)[1]) === 1702060386);
if ($t9) { break 2; }
} while (false);
do {
$t10 = ($l1 !== 2);
if ($t10) { break 1; }
$t11 = $l0; if ($t11 < 0 || $t11 + 2 > $__astroPHP_N) __oob($t11);
$t12 = (((ord($__astroPHP_M[$t11]) | (ord($__astroPHP_M[$t11 + 1]) << 8))) !== 29282);
if ($t12) { break 1; }
$s0 = 1;
return $s0;
} while (false);
do {
$t13 = ($l1 !== 3);
if ($t13) { break 1; }
$t14 = $l0; if ($t14 < 0 || $t14 + 2 > $__astroPHP_N) __oob($t14);
$t15 = (($l0 + 2) & 0xFFFFFFFF); if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$t16 = ((((ord($__astroPHP_M[$t14]) | (ord($__astroPHP_M[$t14 + 1]) << 8))) ^ 28515) | ((ord($__astroPHP_M[$t15])) ^ 108)) & 65535;
if ($t16) { break 1; }
$s0 = 1;
return $s0;
} while (false);
do {
$t17 = ($l1 !== 5);
if ($t17) { break 1; }
$t18 = $l0; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = (($l0 + 4) & 0xFFFFFFFF); if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$t20 = ((unpack('V', $__astroPHP_M, $t18)[1]) ^ 1700949349) | ((ord($__astroPHP_M[$t19])) ^ 100);
if ($t20) { break 1; }
$s0 = 1;
return $s0;
} while (false);
do {
$t21 = ($l1 !== 2);
if ($t21) { break 1; }
$t22 = $l0; if ($t22 < 0 || $t22 + 2 > $__astroPHP_N) __oob($t22);
$t23 = (((ord($__astroPHP_M[$t22]) | (ord($__astroPHP_M[$t22 + 1]) << 8))) !== 29288);
if ($t23) { break 1; }
$s0 = 1;
return $s0;
} while (false);
do {
$t24 = ($l1 !== 3);
if ($t24) { break 1; }
$t25 = $l0; if ($t25 < 0 || $t25 + 2 > $__astroPHP_N) __oob($t25);
$t26 = (($l0 + 2) & 0xFFFFFFFF); if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$t27 = ((((ord($__astroPHP_M[$t25]) | (ord($__astroPHP_M[$t25 + 1]) << 8))) ^ 28009) | ((ord($__astroPHP_M[$t26])) ^ 103)) & 65535;
if ($t27) { break 1; }
$s0 = 1;
return $s0;
} while (false);
do {
$t28 = ($l1 !== 5);
if ($t28) { break 1; }
$t29 = $l0; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = (($l0 + 4) & 0xFFFFFFFF); if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$t31 = ((unpack('V', $__astroPHP_M, $t29)[1]) ^ 1970302569) | ((ord($__astroPHP_M[$t30])) ^ 116);
if ($t31) { break 1; }
$s0 = 1;
return $s0;
} while (false);
do {
$t32 = ($l1 !== 4);
if ($t32) { break 1; }
do {
$t33 = $l0; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = ((unpack('V', $__astroPHP_M, $t33)[1]) !== 1802398060);
if ($t34) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$l2 = 1;
$t35 = $l0; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = ((unpack('V', $__astroPHP_M, $t35)[1]) === 1635018093);
if ($t36) { break 2; }
} while (false);
do {
$t37 = ($l1 !== 5);
if ($t37) { break 1; }
$t38 = $l0; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = (($l0 + 4) & 0xFFFFFFFF); if ($t39 < 0 || $t39 + 1 > $__astroPHP_N) __oob($t39);
$t40 = ((unpack('V', $__astroPHP_M, $t38)[1]) ^ 1634886000) | ((ord($__astroPHP_M[$t39])) ^ 109);
if ($t40) { break 1; }
$s0 = 1;
return $s0;
} while (false);
do {
$t41 = ($l1 !== 6);
if ($t41) { break 1; }
$t42 = $l0; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = (($l0 + 4) & 0xFFFFFFFF); if ($t43 < 0 || $t43 + 2 > $__astroPHP_N) __oob($t43);
$t44 = ((unpack('V', $__astroPHP_M, $t42)[1]) ^ 1920298867) | (((ord($__astroPHP_M[$t43]) | (ord($__astroPHP_M[$t43 + 1]) << 8))) ^ 25955);
if ($t44) { break 1; }
$s0 = 1;
return $s0;
} while (false);
do {
$t45 = ($l1 !== 5);
if ($t45) { break 1; }
$t46 = $l0; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = (($l0 + 4) & 0xFFFFFFFF); if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$s0 = (int)(((((unpack('V', $__astroPHP_M, $t46)[1]) ^ 1667330676) | ((ord($__astroPHP_M[$t47])) ^ 107)) === 0));
return $s0;
} while (false);
$l2 = 0;
$t48 = ($l1 !== 3);
if ($t48) { break 1; }
$t49 = $l0; if ($t49 < 0 || $t49 + 2 > $__astroPHP_N) __oob($t49);
$t50 = (($l0 + 2) & 0xFFFFFFFF); if ($t50 < 0 || $t50 + 1 > $__astroPHP_N) __oob($t50);
$l2 = (int)(((((((ord($__astroPHP_M[$t49]) | (ord($__astroPHP_M[$t49 + 1]) << 8))) ^ 25207) | ((ord($__astroPHP_M[$t50])) ^ 114)) & 65535) === 0));
} while (false);
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
